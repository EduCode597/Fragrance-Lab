<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderAddress;
use App\Models\Payment;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderManagementService
{
    public function update(Order $order, array $data): Order
    {
        return DB::transaction(function () use ($order, $data) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::with(['items', 'shippingAddress', 'latestPayment'])->lockForUpdate()->findOrFail($order->id);

            $wasCancelled = $lockedOrder->status === 'cancelled';
            $willBeCancelled = $data['status'] === 'cancelled';

            if (! $wasCancelled && $willBeCancelled) {
                $this->restoreStock($lockedOrder);
            } elseif ($wasCancelled && ! $willBeCancelled) {
                $this->deductStock($lockedOrder);
            }

            $lockedOrder->update([
                'status' => $data['status'],
            ]);

            if ($lockedOrder->latestPayment) {
                $lockedOrder->latestPayment->update([
                    'method' => $data['payment_method'],
                ]);
            } else {
                Payment::create([
                    'order_id' => $lockedOrder->id,
                    'method' => $data['payment_method'],
                    'status' => 'pending',
                    'amount' => $lockedOrder->total,
                ]);
            }

            $apt = isset($data['shipping_apt']) && trim((string) $data['shipping_apt']) !== ''
                ? trim((string) $data['shipping_apt'])
                : null;

            OrderAddress::where('order_id', $lockedOrder->id)
                ->where('address_type', 'shipping')
                ->update([
                    'address_line1' => trim($data['shipping_address']),
                    'address_line2' => $apt,
                    'region' => $data['shipping_region'],
                    'city' => trim($data['shipping_city']),
                    'postal_code' => trim($data['shipping_postal_code']),
                ]);

            return $lockedOrder->load(['shippingAddress', 'billingAddress', 'latestPayment', 'items']);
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

            $lockedOrder->items()->delete();
            $lockedOrder->addresses()->delete();
            $lockedOrder->payments()->delete();
            $lockedOrder->delete();
        });
    }

    private function restoreStock(Order $order): void
    {
        foreach ($order->items as $item) {
            if (! $item->variant_id) {
                continue;
            }

            $variant = ProductVariant::lockForUpdate()->find($item->variant_id);
            if ($variant && $variant->stock_quantity !== null) {
                $variant->increment('stock_quantity', $item->quantity);
            }
        }
    }

    private function deductStock(Order $order): void
    {
        $lockedVariants = [];

        foreach ($order->items as $item) {
            if (! $item->variant_id) {
                continue;
            }

            $variant = ProductVariant::lockForUpdate()->find($item->variant_id);
            if (! $variant) {
                continue;
            }

            if ($variant->stock_quantity !== null && $variant->stock_quantity < $item->quantity) {
                throw ValidationException::withMessages([
                    'status' => "Cannot restore order: insufficient stock for {$item->product_name} ({$item->size_ml}ml). Available: {$variant->stock_quantity}, needed: {$item->quantity}.",
                ]);
            }

            if ($variant->stock_quantity !== null) {
                $lockedVariants[] = [$variant, $item->quantity];
            }
        }

        foreach ($lockedVariants as [$variant, $qty]) {
            $variant->decrement('stock_quantity', $qty);
        }
    }
}
