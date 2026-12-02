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

        $query = Order::with('customer')->withCount('items');

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($q) use ($like) {
                $q->where('order_number', 'like', $like)
                    ->orWhereHas('customer', function ($cq) use ($like) {
                        $cq->where('email', 'like', $like)
                            ->orWhere('first_name', 'like', $like)
                            ->orWhere('last_name', 'like', $like);
                    });
            });
        }

        if (in_array($status, Order::STATUSES, true)) {
            $query->where('status', $status);
        }

        if (in_array($payment, Order::PAYMENT_METHODS, true)) {
            $query->where('payment_method', $payment);
        }

        if ($region !== '') {
            $query->where('shipping_region', $region);
        }

        $orders = $query->latest('placed_at')->paginate(15)->withQueryString()->through(fn (Order $o) => [
            'id' => $o->id,
            'order_number' => $o->order_number,
            'customer_name' => trim($o->customer->first_name.' '.$o->customer->last_name),
            'customer_email' => $o->customer->email,
            'status' => $o->status,
            'payment_method' => $o->payment_method,
            'shipping_region' => $o->shipping_region,
            'shipping_city' => $o->shipping_city,
            'items_count' => $o->items_count,
            'subtotal' => (float) $o->subtotal,
            'discount_amount' => (float) $o->discount_amount,
            'shipping_fee' => (float) $o->shipping_fee,
            'total' => (float) $o->total,
            'placed_at' => $o->placed_at?->toIso8601String(),
        ]);

        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
            'statuses' => Order::STATUSES,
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
        $order->load(['customer', 'items']);

        return Inertia::render('Admin/Orders/Show', [
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'payment_method' => $order->payment_method,
                'discount_code' => $order->discount_code,
                'subtotal' => (float) $order->subtotal,
                'discount_amount' => (float) $order->discount_amount,
                'shipping_fee' => (float) $order->shipping_fee,
                'total' => (float) $order->total,
                'shipping_address' => $order->shipping_address,
                'shipping_apt' => $order->shipping_apt ?? '',
                'shipping_region' => $order->shipping_region,
                'shipping_city' => $order->shipping_city,
                'shipping_postal_code' => $order->shipping_postal_code,
                'billing_same_as_shipping' => (bool) $order->billing_same_as_shipping,
                'billing_address' => $order->billing_address,
                'billing_city' => $order->billing_city,
                'billing_postal_code' => $order->billing_postal_code,
                'notes' => $order->notes ?? '',
                'placed_at' => $order->placed_at?->toIso8601String(),
                'customer' => [
                    'id' => $order->customer->id,
                    'first_name' => $order->customer->first_name,
                    'last_name' => $order->customer->last_name,
                    'email' => $order->customer->email,
                    'phone' => $order->customer->phone,
                    'newsletter_opt_in' => (bool) $order->customer->newsletter_opt_in,
                ],
                'items' => $order->items->map(fn ($i) => [
                    'id' => $i->id,
                    'perfume_id' => $i->perfume_id,
                    'perfume_name' => $i->perfume_name,
                    'gender' => $i->gender,
                    'size_label' => $i->size_label,
                    'quantity' => $i->quantity,
                    'unit_price' => (float) $i->unit_price,
                    'unit_cost' => $i->unit_cost !== null ? (float) $i->unit_cost : null,
                    'line_total' => (float) $i->line_total,
                ])->values()->all(),
            ],
            'statuses' => Order::STATUSES,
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
