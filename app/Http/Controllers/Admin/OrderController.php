<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderRequest;
use App\Models\Order;
use App\Services\OrderManagementService;
use App\Support\CatalogData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $payment = (string) $request->query('payment_method', '');
        $region = (string) $request->query('region', '');

        $query = Order::with(['shippingAddress', 'latestPayment'])->withCount('items');

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($q) use ($like) {
                $q->where('order_number', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhereHas('shippingAddress', function ($aq) use ($like) {
                        $aq->where('first_name', 'like', $like)
                            ->orWhere('last_name', 'like', $like);
                    });
            });
        }

        if (in_array($status, array_keys(Order::STATUSES), true)) {
            $query->where('status', $status);
        }

        if (in_array($payment, array_keys(Order::PAYMENT_METHODS), true)) {
            $query->whereHas('latestPayment', fn ($pq) => $pq->where('method', $payment));
        }

        if ($region !== '') {
            $query->whereHas('shippingAddress', fn ($aq) => $aq->where('region', $region));
        }

        $orders = $query->latest('created_at')->paginate(15)->withQueryString()->through(function (Order $o) {
            $shipping = $o->shippingAddress;

            return [
                'id' => $o->id,
                'order_number' => $o->order_number,
                'customer_name' => $shipping ? trim($shipping->first_name.' '.$shipping->last_name) : $o->email,
                'customer_email' => $o->email,
                'status' => $o->status,
                'payment_method' => $o->latestPayment?->method ?? 'cash_on_delivery',
                'shipping_region' => $shipping?->region ?? '',
                'shipping_city' => $shipping?->city ?? '',
                'items_count' => $o->items_count,
                'subtotal' => (float) $o->subtotal,
                'discount_amount' => (float) $o->discount_amount,
                'shipping_fee' => (float) $o->shipping_fee,
                'total' => (float) $o->total,
                'placed_at' => $o->created_at?->toIso8601String(),
            ];
        });

        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
            'statuses' => array_keys(Order::STATUSES),
            'paymentMethods' => Order::PAYMENT_METHODS,
            'regions' => array_keys(CatalogData::regions()),
            'filters' => [
                'q' => $search,
                'status' => $status,
                'payment_method' => $payment,
                'region' => $region,
            ],
        ]);
    }

    public function show(Order $order): Response
    {
        $order->load(['shippingAddress', 'billingAddress', 'latestPayment', 'items.variant.product']);
        $shipping = $order->shippingAddress;
        $billing = $order->billingAddress;

        return Inertia::render('Admin/Orders/Show', [
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'payment_method' => $order->latestPayment?->method ?? 'cash_on_delivery',
                'discount_code' => null,
                'subtotal' => (float) $order->subtotal,
                'discount_amount' => (float) $order->discount_amount,
                'shipping_fee' => (float) $order->shipping_fee,
                'total' => (float) $order->total,
                'shipping_address' => $shipping?->address_line1 ?? '',
                'shipping_apt' => $shipping?->address_line2 ?? '',
                'shipping_region' => $shipping?->region ?? '',
                'shipping_city' => $shipping?->city ?? '',
                'shipping_postal_code' => $shipping?->postal_code ?? '',
                'billing_same_as_shipping' => $billing && $shipping
                    ? ($billing->address_line1 === $shipping->address_line1 && $billing->postal_code === $shipping->postal_code)
                    : true,
                'billing_address' => $billing?->address_line1,
                'billing_city' => $billing?->city,
                'billing_postal_code' => $billing?->postal_code,
                'notes' => '',
                'placed_at' => $order->created_at?->toIso8601String(),
                'customer' => [
                    'id' => $order->id,
                    'first_name' => $shipping?->first_name ?? '',
                    'last_name' => $shipping?->last_name ?? '',
                    'email' => $order->email,
                    'phone' => $order->phone,
                    'newsletter_opt_in' => (bool) $order->marketing_opt_in,
                ],
                'items' => $order->items->map(fn ($i) => [
                    'id' => $i->id,
                    'perfume_id' => $i->variant?->product_id,
                    'perfume_name' => $i->product_name,
                    'gender' => $i->variant?->product?->audience ?? 'all',
                    'size_label' => $i->size_ml.'ml',
                    'quantity' => $i->quantity,
                    'unit_price' => (float) $i->unit_price,
                    'unit_cost' => null,
                    'line_total' => (float) ($i->unit_price * $i->quantity),
                ])->values()->all(),
            ],
            'statuses' => array_keys(Order::STATUSES),
            'paymentMethods' => Order::PAYMENT_METHODS,
            'regions' => CatalogData::regions(),
        ]);
    }

    public function update(UpdateOrderRequest $request, Order $order, OrderManagementService $service): RedirectResponse
    {
        $updated = $service->update($order, $request->validated());

        return redirect()
            ->route('admin.orders.show', $updated->id)
            ->with('success', "Order {$updated->order_number} updated.");
    }

    public function destroy(Order $order, OrderManagementService $service): RedirectResponse
    {
        $number = $order->order_number;
        $service->delete($order);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', "Order {$number} deleted.");
    }
}
