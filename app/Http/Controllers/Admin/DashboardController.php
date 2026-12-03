<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $activePerfumes = Product::active()->count();
        $lowStockVariants = ProductVariant::whereHas('product', fn ($q) => $q->active())
            ->where('stock_quantity', '<=', 10)
            ->count();

        $totalOrders = Order::where('status', '<>', 'cancelled')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        $grossRevenue = (float) Order::where('status', '<>', 'cancelled')->sum('total');

        $recentOrders = Order::with(['shippingAddress', 'latestPayment'])
            ->withCount('items')
            ->latest('created_at')
            ->limit(8)
            ->get()
            ->map(function (Order $o) {
                $shipping = $o->shippingAddress;

                return [
                    'id' => $o->id,
                    'order_number' => $o->order_number,
                    'customer_name' => $shipping ? trim($shipping->first_name.' '.$shipping->last_name) : $o->email,
                    'customer_email' => $o->email,
                    'status' => $o->status,
                    'payment_method' => $o->latestPayment?->method ?? 'cash_on_delivery',
                    'shipping_region' => $shipping?->region ?? '',
                    'items_count' => $o->items_count,
                    'total' => (float) $o->total,
                    'placed_at' => $o->created_at?->toIso8601String(),
                ];
            });

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'active_perfumes' => $activePerfumes,
                'low_stock_variants' => $lowStockVariants,
                'total_orders' => $totalOrders,
                'cancelled_orders' => $cancelledOrders,
                'gross_revenue' => round($grossRevenue, 2),
            ],
            'recentOrders' => $recentOrders,
        ]);
    }
}
