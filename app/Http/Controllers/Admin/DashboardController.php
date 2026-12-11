<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Perfume;
use App\Models\PerfumeVariant;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $activePerfumes = Perfume::active()->count();
        $lowStockVariants = PerfumeVariant::whereHas('perfume', fn ($q) => $q->active())
            ->where('stock_qty', '<=', 10)
            ->count();

        $totalOrders = Order::where('status', '<>', 'cancelled')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        $grossRevenue = (float) Order::where('status', '<>', 'cancelled')->sum('total');

        $recentOrders = Order::with('customer')
            ->withCount('items')
            ->latest('placed_at')
            ->limit(8)
            ->get()
            ->map(fn (Order $o) => [
                'id' => $o->id,
                'order_number' => $o->order_number,
                'customer_name' => trim($o->customer->first_name.' '.$o->customer->last_name),
                'customer_email' => $o->customer->email,
                'status' => $o->status,
                'payment_method' => $o->payment_method,
                'shipping_region' => $o->shipping_region,
                'items_count' => $o->items_count,
                'total' => (float) $o->total,
                'placed_at' => $o->placed_at?->toIso8601String(),
            ]);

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
