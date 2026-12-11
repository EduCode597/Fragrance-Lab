<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PerfumeVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderManagementService
{
    public function __construct(
        private readonly DatabaseMirrorService $mirror
    ) {}

    public function update(Order $order, array $data): Order
    {
        return DB::transaction(function () use ($order, $data) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::with('items')->lockForUpdate()->findOrFail($order->id);

            $wasCancelled = $lockedOrder->status === 'cancelled';
            $willBeCancelled = $data['status'] === 'cancelled';

            if (! $wasCancelled && $willBeCancelled) {
                $this->restoreStock($lockedOrder);
            } elseif ($wasCancelled && ! $willBeCancelled) {
                $this->deductStock($lockedOrder);
            }

            $lockedOrder->update([
                'status' => $data['status'],
                'payment_method' => $data['payment_method'],
                'shipping_address' => trim($data['shipping_address']),
                'shipping_apt' => isset($data['shipping_apt']) && trim((string) $data['shipping_apt']) !== ''
                    ? trim((string) $data['shipping_apt'])
                    : null,
                'shipping_region' => $data['shipping_region'],
                'shipping_city' => trim($data['shipping_city']),
                'shipping_postal_code' => trim($data['shipping_postal_code']),
                'notes' => isset($data['notes']) && trim((string) $data['notes']) !== ''
                    ? trim((string) $data['notes'])
                    : null,
            ]);

            $lockedOrder->load(['customer', 'items']);
            $this->mirror->syncOrderUpdated($lockedOrder);

            return $lockedOrder;
        });
    }

    public function delete(Order $order): void
    {
        DB::transaction(function () use ($order) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::with('items')->lockForUpdate()->findOrFail($order->id);

            if ($lockedOrder->status !== 'cancelled') {
                $this->restoreStock($lockedOrder);
            }

            $this->mirror->deleteOrder($lockedOrder);
            $lockedOrder->delete();
        });
    }

    private function restoreStock(Order $order): void
    {
        foreach ($order->items as $item) {
            if (! $item->perfume_variant_id) {
                continue;
            }

            $variant = PerfumeVariant::lockForUpdate()->find($item->perfume_variant_id);
            if ($variant) {
                $variant->increment('stock_qty', $item->quantity);
                $this->mirror->syncVariantStock($variant->refresh());
            }
        }
    }

    private function deductStock(Order $order): void
    {
        $lockedVariants = [];

        foreach ($order->items as $item) {
            if (! $item->perfume_variant_id) {
                continue;
            }

            $variant = PerfumeVariant::lockForUpdate()->find($item->perfume_variant_id);
            if (! $variant) {
                continue;
            }

            if ($variant->stock_qty < $item->quantity) {
                throw ValidationException::withMessages([
                    'status' => "Cannot restore order: insufficient stock for {$item->perfume_name} ({$item->size_label}). Available: {$variant->stock_qty}, needed: {$item->quantity}.",
                ]);
            }

            $lockedVariants[] = [$variant, $item->quantity];
        }

        foreach ($lockedVariants as [$variant, $qty]) {
            $variant->decrement('stock_qty', $qty);
            $this->mirror->syncVariantStock($variant->refresh());
        }
    }
}
