<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Perfume;
use App\Models\PerfumeVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseMirrorService
{
    public function syncPerfume(Perfume $perfume): void
    {
        $perfume->loadMissing(['scentNotes', 'variants']);

        if (Schema::hasTable('products')) {
            DB::table('products')->updateOrInsert(
                ['id' => $perfume->id],
                [
                    'name' => $perfume->name,
                    'inspired_by' => $perfume->inspired_by,
                    'audience' => $perfume->gender,
                    'image_url' => $perfume->image_path,
                    'is_active' => $perfume->is_active ? 1 : 0,
                ]
            );
        }

        if (Schema::hasTable('product_scent_notes')) {
            DB::table('product_scent_notes')
                ->where('product_id', $perfume->id)
                ->delete();

            $noteRows = $perfume->scentNotes
                ->pluck('id')
                ->unique()
                ->map(fn ($noteId) => [
                    'product_id' => $perfume->id,
                    'scent_note_id' => (int) $noteId,
                ])
                ->values()
                ->all();

            if ($noteRows !== []) {
                DB::table('product_scent_notes')->insert($noteRows);
            }
        }

        if (Schema::hasTable('product_variants')) {
            $keptSizes = [];

            foreach ($perfume->variants as $variant) {
                $sizeMl = $this->parseSizeMl($variant->size_label);
                if ($sizeMl <= 0) {
                    continue;
                }

                $keptSizes[] = $sizeMl;

                $existing = DB::table('product_variants')
                    ->where('product_id', $perfume->id)
                    ->where('size_ml', $sizeMl)
                    ->first();

                if ($existing) {
                    DB::table('product_variants')
                        ->where('id', $existing->id)
                        ->update([
                            'price' => round((float) $variant->price, 2),
                            'stock_quantity' => (int) $variant->stock_qty,
                        ]);
                } else {
                    $candidateId = (int) $variant->id;
                    $idTaken = DB::table('product_variants')
                        ->where('id', $candidateId)
                        ->exists();

                    $newId = $idTaken
                        ? ((int) DB::table('product_variants')->lockForUpdate()->max('id')) + 1
                        : $candidateId;

                    DB::table('product_variants')->insert([
                        'id' => $newId,
                        'product_id' => $perfume->id,
                        'size_ml' => $sizeMl,
                        'price' => round((float) $variant->price, 2),
                        'stock_quantity' => (int) $variant->stock_qty,
                    ]);
                }
            }

            $pruneQuery = DB::table('product_variants')->where('product_id', $perfume->id);
            if ($keptSizes !== []) {
                $pruneQuery->whereNotIn('size_ml', $keptSizes);
            }
            $pruneQuery->delete();
        }
    }

    public function deletePerfume(Perfume $perfume): void
    {
        if (Schema::hasTable('product_scent_notes')) {
            DB::table('product_scent_notes')
                ->where('product_id', $perfume->id)
                ->delete();
        }

        if (Schema::hasTable('product_variants')) {
            DB::table('product_variants')
                ->where('product_id', $perfume->id)
                ->delete();
        }

        if (Schema::hasTable('products')) {
            DB::table('products')
                ->where('id', $perfume->id)
                ->delete();
        }
    }

    public function syncVariantStock(PerfumeVariant $variant): void
    {
        if (! Schema::hasTable('product_variants')) {
            return;
        }

        $sizeMl = $this->parseSizeMl($variant->size_label);
        if ($sizeMl <= 0) {
            return;
        }

        DB::table('product_variants')
            ->where('product_id', $variant->perfume_id)
            ->where('size_ml', $sizeMl)
            ->update([
                'stock_quantity' => (int) $variant->stock_qty,
            ]);
    }

    public function syncOrderCreated(Order $order): void
    {
        $order->loadMissing('customer');

        if (Schema::hasTable('order_addresses')) {
            $firstName = $this->truncate($order->customer?->first_name ?? '', 100);
            $lastName = $this->truncate($order->customer?->last_name ?? '', 100);

            $this->upsertOrderAddress($order->id, 'shipping', [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'address_line1' => $this->truncate($order->shipping_address, 255),
                'address_line2' => $order->shipping_apt !== null ? $this->truncate($order->shipping_apt, 255) : null,
                'region' => $this->truncate($order->shipping_region, 100),
                'city' => $this->truncate($order->shipping_city, 100),
                'postal_code' => $this->truncate($order->shipping_postal_code, 4),
            ]);

            $billingSame = (bool) $order->billing_same_as_shipping;
            $this->upsertOrderAddress($order->id, 'billing', [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'address_line1' => $this->truncate($billingSame ? $order->shipping_address : ($order->billing_address ?? ''), 255),
                'address_line2' => $billingSame && $order->shipping_apt !== null
                    ? $this->truncate($order->shipping_apt, 255)
                    : null,
                'region' => $billingSame ? $this->truncate($order->shipping_region, 100) : null,
                'city' => $this->truncate($billingSame ? $order->shipping_city : ($order->billing_city ?? ''), 100),
                'postal_code' => $this->truncate($billingSame ? $order->shipping_postal_code : ($order->billing_postal_code ?? ''), 4),
            ]);
        }

        if (Schema::hasTable('payments')) {
            $mappedStatus = $this->mapPaymentStatus($order->status);
            $nextId = ((int) DB::table('payments')->lockForUpdate()->max('id')) + 1;

            DB::table('payments')->insert([
                'id' => $nextId,
                'order_id' => $order->id,
                'method' => $this->mapPaymentMethod($order->payment_method),
                'status' => $mappedStatus,
                'amount' => round((float) $order->total, 2),
                'provider_reference' => null,
                'paid_at' => $mappedStatus === 'paid' ? now() : null,
            ]);
        }
    }

    public function syncOrderUpdated(Order $order): void
    {
        $order->loadMissing('customer');

        if (Schema::hasTable('order_addresses')) {
            $firstName = $this->truncate($order->customer?->first_name ?? '', 100);
            $lastName = $this->truncate($order->customer?->last_name ?? '', 100);

            $shippingPayload = [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'address_line1' => $this->truncate($order->shipping_address, 255),
                'address_line2' => $order->shipping_apt !== null ? $this->truncate($order->shipping_apt, 255) : null,
                'region' => $this->truncate($order->shipping_region, 100),
                'city' => $this->truncate($order->shipping_city, 100),
                'postal_code' => $this->truncate($order->shipping_postal_code, 4),
            ];

            $this->upsertOrderAddress($order->id, 'shipping', $shippingPayload);

            if ((bool) $order->billing_same_as_shipping) {
                $this->upsertOrderAddress($order->id, 'billing', $shippingPayload);
            }
        }

        if (Schema::hasTable('payments')) {
            $mappedMethod = $this->mapPaymentMethod($order->payment_method);
            $mappedStatus = $this->mapPaymentStatus($order->status);
            $existing = DB::table('payments')->where('order_id', $order->id)->orderByDesc('id')->first();

            if ($existing) {
                $paidAt = match ($mappedStatus) {
                    'paid' => $existing->paid_at ?? now(),
                    default => null,
                };

                DB::table('payments')
                    ->where('id', $existing->id)
                    ->update([
                        'method' => $mappedMethod,
                        'status' => $mappedStatus,
                        'amount' => round((float) $order->total, 2),
                        'paid_at' => $paidAt,
                    ]);
            } else {
                $nextId = ((int) DB::table('payments')->lockForUpdate()->max('id')) + 1;

                DB::table('payments')->insert([
                    'id' => $nextId,
                    'order_id' => $order->id,
                    'method' => $mappedMethod,
                    'status' => $mappedStatus,
                    'amount' => round((float) $order->total, 2),
                    'provider_reference' => null,
                    'paid_at' => $mappedStatus === 'paid' ? now() : null,
                ]);
            }
        }
    }

    public function deleteOrder(Order $order): void
    {
        if (Schema::hasTable('order_addresses')) {
            DB::table('order_addresses')
                ->where('order_id', $order->id)
                ->delete();
        }

        if (Schema::hasTable('payments')) {
            DB::table('payments')
                ->where('order_id', $order->id)
                ->delete();
        }
    }

    private function upsertOrderAddress(int $orderId, string $addressType, array $payload): void
    {
        DB::table('order_addresses')->updateOrInsert(
            [
                'order_id' => $orderId,
                'address_type' => $addressType,
            ],
            $payload
        );
    }

    private function mapPaymentMethod(string $paymentMethod): string
    {
        return match (strtolower(trim($paymentMethod))) {
            'qrph' => 'qrph',
            'credit or debit card', 'card' => 'card',
            'cash on delivery', 'cash_on_delivery' => 'cash_on_delivery',
            default => 'cash_on_delivery',
        };
    }

    private function mapPaymentStatus(string $orderStatus): string
    {
        return match (strtolower(trim($orderStatus))) {
            'paid', 'processing', 'shipped', 'delivered' => 'paid',
            'cancelled' => 'cancelled',
            default => 'pending',
        };
    }

    private function truncate(string $value, int $maxLength): string
    {
        return mb_substr($value, 0, $maxLength);
    }

    private function parseSizeMl(string $sizeLabel): int
    {
        return (int) preg_replace('/\D+/', '', $sizeLabel);
    }
}
