<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Services\CheckoutService;
use App\Support\CatalogData;
use App\Support\PricingRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    public function show(): Response
    {
        return Inertia::render('Storefront/Checkout', [
            'regions' => CatalogData::regions(),
            'paymentMethods' => Order::PAYMENT_METHODS,
            'catalogIndex' => StorefrontController::buildCatalogIndex(),
            'shippingConfig' => PricingRules::config(),
        ]);
    }

    public function store(CheckoutRequest $request, CheckoutService $checkout): RedirectResponse
    {
        $order = $checkout->placeOrder($request->validated());

        $confirmed = $request->session()->get('last_confirmed_orders', []);
        $confirmed[] = $order->order_number;
        $request->session()->put('last_confirmed_orders', array_slice(array_values(array_unique($confirmed)), -20));

        return redirect()->route('orders.confirmation', $order->order_number);
    }

    public function confirmation(Request $request, Order $order): Response
    {
        $allowedNumbers = $request->session()->get('last_confirmed_orders', []);
        $isAdmin = (bool) $request->user()?->is_admin;

        if (! $isAdmin && ! in_array($order->order_number, $allowedNumbers, true)) {
            abort(404);
        }

        $order->load(['shippingAddress', 'items', 'latestPayment']);
        $shipping = $order->shippingAddress;

        return Inertia::render('Storefront/OrderConfirmation', [
            'order' => [
                'order_number' => $order->order_number,
                'status' => $order->status,
                'payment_method' => $order->latestPayment?->method ?? 'cash_on_delivery',
                'subtotal' => (float) $order->subtotal,
                'discount_code' => null,
                'discount_amount' => (float) $order->discount_amount,
                'shipping_fee' => (float) $order->shipping_fee,
                'total' => (float) $order->total,
                'placed_at' => $order->created_at?->toIso8601String(),
                'shipping_region' => $shipping?->region,
                'shipping_city' => $shipping?->city,
                'customer' => [
                    'first_name' => $shipping?->first_name ?? '',
                    'last_name' => $shipping?->last_name ?? '',
                    'email' => $order->email,
                ],
                'items' => $order->items->map(fn ($i) => [
                    'perfume_name' => $i->product_name,
                    'size_label' => $i->size_ml.'ml',
                    'quantity' => $i->quantity,
                    'unit_price' => (float) $i->unit_price,
                    'line_total' => (float) ($i->unit_price * $i->quantity),
                ])->values()->all(),
            ],
        ]);
    }
}
