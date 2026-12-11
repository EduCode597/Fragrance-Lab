<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Perfume;
use App\Models\PerfumeVariant;
use App\Support\PricingRules;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(
        private readonly DatabaseMirrorService $mirror
    ) {}

    public function placeOrder(array $validated): Order
    {
        return DB::transaction(function () use ($validated) {
            // Consolidate duplicate (perfume_id, size_label) entries safely
            $requested = [];
            foreach ($validated['items'] as $entry) {
                $key = $entry['perfume_id'].'|'.$entry['size_label'];
                if (! isset($requested[$key])) {
                    $requested[$key] = [
                        'perfume_id' => (int) $entry['perfume_id'],
                        'size_label' => (string) $entry['size_label'],
                        'quantity' => 0,
                    ];
                }
                $requested[$key]['quantity'] += (int) $entry['quantity'];
            }

            $subtotal = 0.0;
            $resolvedLines = [];

            foreach ($requested as $req) {
                $perfume = Perfume::active()->find($req['perfume_id']);
                if (! $perfume) {
                    throw ValidationException::withMessages([
                        'items' => 'One or more selected perfumes are no longer available.',
                    ]);
                }

                $variant = PerfumeVariant::where('perfume_id', $perfume->id)
                    ->where('size_label', $req['size_label'])
                    ->lockForUpdate()
                    ->first();

                if (! $variant) {
                    throw ValidationException::withMessages([
                        'items' => "Selected size ({$req['size_label']}) for {$perfume->name} is unavailable.",
                    ]);
                }

                if ($variant->stock_qty < $req['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Insufficient stock for {$perfume->name} ({$variant->size_label}). Available: {$variant->stock_qty}.",
                    ]);
                }

                $unitPrice = (float) $variant->price;
                $lineTotal = round($unitPrice * $req['quantity'], 2);
                $subtotal += $lineTotal;

                $resolvedLines[] = [
                    'perfume' => $perfume,
                    'variant' => $variant,
                    'quantity' => $req['quantity'],
                    'unit_price' => $unitPrice,
                    'unit_cost' => $variant->unit_cost !== null ? (float) $variant->unit_cost : null,
                    'line_total' => $lineTotal,
                ];
            }

            $totals = PricingRules::calculate($subtotal, $validated['discount_code'] ?? null);

            $customer = Customer::updateOrCreate(
                ['email' => strtolower(trim($validated['email']))],
                [
                    'first_name' => trim($validated['first_name']),
                    'last_name' => trim($validated['last_name']),
                    'phone' => trim($validated['phone']),
                    'newsletter_opt_in' => (bool) ($validated['newsletter_opt_in'] ?? false),
                    'default_region' => $validated['shipping_region'],
                    'default_city' => trim($validated['shipping_city']),
                ]
            );

            $billingSame = (bool) $validated['billing_same_as_shipping'];

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'customer_id' => $customer->id,
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'discount_code' => $totals['discount_code'],
                'subtotal' => $totals['subtotal'],
                'discount_amount' => $totals['discount_amount'],
                'shipping_fee' => $totals['shipping_fee'],
                'total' => $totals['total'],
                'shipping_address' => trim($validated['shipping_address']),
                'shipping_apt' => isset($validated['shipping_apt']) && trim((string) $validated['shipping_apt']) !== ''
                    ? trim((string) $validated['shipping_apt'])
                    : null,
                'shipping_region' => $validated['shipping_region'],
                'shipping_city' => trim($validated['shipping_city']),
                'shipping_postal_code' => trim($validated['shipping_postal_code']),
                'billing_same_as_shipping' => $billingSame,
                'billing_address' => $billingSame ? null : trim((string) ($validated['billing_address'] ?? '')),
                'billing_city' => $billingSame ? null : trim((string) ($validated['billing_city'] ?? '')),
                'billing_postal_code' => $billingSame ? null : trim((string) ($validated['billing_postal_code'] ?? '')),
                'placed_at' => now(),
            ]);

            foreach ($resolvedLines as $line) {
                $line['variant']->decrement('stock_qty', $line['quantity']);
                $this->mirror->syncVariantStock($line['variant']->refresh());

                OrderItem::create([
                    'order_id' => $order->id,
                    'perfume_id' => $line['perfume']->id,
                    'perfume_variant_id' => $line['variant']->id,
                    'perfume_name' => $line['perfume']->name,
                    'gender' => $line['perfume']->gender,
                    'size_label' => $line['variant']->size_label,
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'unit_cost' => $line['unit_cost'],
                    'line_total' => $line['line_total'],
                ]);
            }

            $order->load(['customer', 'items']);
            $this->mirror->syncOrderCreated($order);

            return $order;
        });
    }

    private function generateOrderNumber(): string
    {
        do {
            $candidate = 'FLPH-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (Order::where('order_number', $candidate)->exists());

        return $candidate;
    }
}
