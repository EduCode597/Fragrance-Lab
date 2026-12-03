<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderAddress;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\PricingRules;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function placeOrder(array $validated): Order
    {
        return DB::transaction(function () use ($validated) {
            $requested = [];
            foreach ($validated['items'] as $entry) {
                $sizeMl = (int) preg_replace('/\D+/', '', (string) $entry['size_label']);
                $key = $entry['perfume_id'].'|'.$sizeMl;
                if (! isset($requested[$key])) {
                    $requested[$key] = [
                        'product_id' => (int) $entry['perfume_id'],
                        'size_ml' => $sizeMl,
                        'size_label' => (string) $entry['size_label'],
                        'quantity' => 0,
                    ];
                }
                $requested[$key]['quantity'] += (int) $entry['quantity'];
            }

            $subtotal = 0.0;
            $resolvedLines = [];

            foreach ($requested as $req) {
                $product = Product::active()->find($req['product_id']);
                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => 'One or more selected perfumes are no longer available.',
                    ]);
                }

                $variant = ProductVariant::where('product_id', $product->id)
                    ->where('size_ml', $req['size_ml'])
                    ->lockForUpdate()
                    ->first();

                if (! $variant) {
                    throw ValidationException::withMessages([
                        'items' => "Selected size ({$req['size_label']}) for {$product->name} is unavailable.",
                    ]);
                }

                if ($variant->stock_quantity !== null && $variant->stock_quantity < $req['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Insufficient stock for {$product->name} ({$variant->size_ml}ml). Available: {$variant->stock_quantity}.",
                    ]);
                }

                $unitPrice = (float) $variant->price;
                $lineTotal = round($unitPrice * $req['quantity'], 2);
                $subtotal += $lineTotal;

                $resolvedLines[] = [
                    'product' => $product,
                    'variant' => $variant,
                    'quantity' => $req['quantity'],
                    'unit_price' => $unitPrice,
                ];
            }

            $totals = PricingRules::calculate($subtotal, $validated['discount_code'] ?? null);

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'email' => strtolower(trim($validated['email'])),
                'phone' => trim($validated['phone']),
                'marketing_opt_in' => (bool) ($validated['newsletter_opt_in'] ?? false),
                'subtotal' => $totals['subtotal'],
                'discount_amount' => $totals['discount_amount'],
                'shipping_fee' => $totals['shipping_fee'],
                'total' => $totals['total'],
                'status' => 'pending',
            ]);

            $firstName = trim($validated['first_name']);
            $lastName = trim($validated['last_name']);
            $apt = isset($validated['shipping_apt']) && trim((string) $validated['shipping_apt']) !== ''
                ? trim((string) $validated['shipping_apt'])
                : null;

            OrderAddress::create([
                'order_id' => $order->id,
                'address_type' => 'shipping',
                'first_name' => $firstName,
                'last_name' => $lastName,
                'address_line1' => trim($validated['shipping_address']),
                'address_line2' => $apt,
                'region' => $validated['shipping_region'],
                'city' => trim($validated['shipping_city']),
                'postal_code' => trim($validated['shipping_postal_code']),
            ]);

            $billingSame = (bool) $validated['billing_same_as_shipping'];
            OrderAddress::create([
                'order_id' => $order->id,
                'address_type' => 'billing',
                'first_name' => $firstName,
                'last_name' => $lastName,
                'address_line1' => $billingSame ? trim($validated['shipping_address']) : trim((string) ($validated['billing_address'] ?? '')),
                'address_line2' => $billingSame ? $apt : null,
                'region' => $billingSame ? $validated['shipping_region'] : null,
                'city' => $billingSame ? trim($validated['shipping_city']) : trim((string) ($validated['billing_city'] ?? '')),
                'postal_code' => $billingSame ? trim($validated['shipping_postal_code']) : trim((string) ($validated['billing_postal_code'] ?? '')),
            ]);

            foreach ($resolvedLines as $line) {
                if ($line['variant']->stock_quantity !== null) {
                    $line['variant']->decrement('stock_quantity', $line['quantity']);
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'variant_id' => $line['variant']->id,
                    'product_name' => $line['product']->name,
                    'size_ml' => $line['variant']->size_ml,
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => $validated['payment_method'],
                'status' => 'pending',
                'amount' => $totals['total'],
            ]);

            return $order;
        });
    }

    private function generateOrderNumber(): string
    {
        do {
            $candidate = 'FL-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        } while (Order::where('order_number', $candidate)->exists());

        return $candidate;
    }
}
