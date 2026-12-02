<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Perfume;
use App\Models\User;
use App\Services\CheckoutService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::where('email', 'admin@fragrancelab.ph')->firstOrFail();
    }

    private function placeSampleOrder(Perfume $perfume, int $qty = 3, array $overrides = []): Order
    {
        return app(CheckoutService::class)->placeOrder(array_merge([
            'email' => 'customer@example.ph',
            'first_name' => 'Carlo',
            'last_name' => 'Mendoza',
            'phone' => '09171234567',
            'shipping_address' => '45 Katipunan Ave',
            'shipping_region' => 'NCR - National Capital Region',
            'shipping_city' => 'Quezon City',
            'shipping_postal_code' => '1108',
            'payment_method' => 'QRPh',
            'billing_same_as_shipping' => true,
            'items' => [['perfume_id' => $perfume->id, 'size_label' => '50ml', 'quantity' => $qty]],
        ], $overrides));
    }

    public function test_admin_can_list_filter_and_view_orders(): void
    {
        $this->seed(DatabaseSeeder::class);

        $perfume = Perfume::where('name', 'Baccarat')->firstOrFail();
        $o1 = $this->placeSampleOrder($perfume, 1, [
            'email' => 'alpha@example.ph',
            'payment_method' => 'QRPh',
            'shipping_region' => 'NCR - National Capital Region',
        ]);
        $o2 = $this->placeSampleOrder($perfume, 1, [
            'email' => 'beta@example.ph',
            'payment_method' => 'Cash on delivery',
            'shipping_region' => 'Region VII - Central Visayas',
            'shipping_city' => 'Cebu City',
        ]);
        $o2->update(['status' => 'shipped']);

        $this->actingAs($this->admin())
            ->get('/admin/orders?status=shipped&payment_method=Cash+on+delivery&region=Region+VII+-+Central+Visayas&q=beta')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Orders/Index')
                ->has('orders.data', 1)
                ->where('orders.data.0.order_number', $o2->order_number)
            );

        $this->actingAs($this->admin())
            ->get("/admin/orders/{$o1->id}")
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Orders/Show')
                ->where('order.order_number', $o1->order_number)
                ->has('order.items', 1)
            );
    }

    public function test_admin_can_update_order_status_shipping_and_notes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $perfume = Perfume::where('name', 'Baccarat')->firstOrFail();
        $order = $this->placeSampleOrder($perfume, 1);

        $this->actingAs($this->admin())
            ->put("/admin/orders/{$order->id}", [
                'status' => 'shipped',
                'payment_method' => 'Cash on delivery',
                'shipping_address' => '88 Ortigas Ave',
                'shipping_apt' => 'Floor 5',
                'shipping_region' => 'NCR - National Capital Region',
                'shipping_city' => 'Pasig',
                'shipping_postal_code' => '1605',
                'notes' => 'Dispatched via LBC',
            ])
            ->assertRedirect("/admin/orders/{$order->id}");

        $order->refresh();
        $this->assertSame('shipped', $order->status);
        $this->assertSame('Pasig', $order->shipping_city);
        $this->assertSame('Dispatched via LBC', $order->notes);
    }

    public function test_cancelling_order_restores_stock_once_and_deleting_cancelled_order_does_not_double_restore(): void
    {
        $this->seed(DatabaseSeeder::class);

        $perfume = Perfume::with('variants')->where('name', 'Baccarat')->firstOrFail();
        $variant = $perfume->variants->firstWhere('size_label', '50ml');
        $variant->update(['stock_qty' => 10]);

        $order = $this->placeSampleOrder($perfume, 3);
        $this->assertSame(7, $variant->fresh()->stock_qty);

        // Cancel order -> restores stock to 10
        $this->actingAs($this->admin())->put("/admin/orders/{$order->id}", [
            'status' => 'cancelled',
            'payment_method' => $order->payment_method,
            'shipping_address' => $order->shipping_address,
            'shipping_region' => $order->shipping_region,
            'shipping_city' => $order->shipping_city,
            'shipping_postal_code' => $order->shipping_postal_code,
            'notes' => 'Customer requested cancel',
        ])->assertRedirect();
        $this->assertSame(10, $variant->fresh()->stock_qty);

        // Updating notes while still cancelled -> stock stays 10
        $this->actingAs($this->admin())->put("/admin/orders/{$order->id}", [
            'status' => 'cancelled',
            'payment_method' => $order->payment_method,
            'shipping_address' => $order->shipping_address,
            'shipping_region' => $order->shipping_region,
            'shipping_city' => $order->shipping_city,
            'shipping_postal_code' => $order->shipping_postal_code,
            'notes' => 'Refund confirmed',
        ])->assertRedirect();
        $this->assertSame(10, $variant->fresh()->stock_qty);

        // Deleting already-cancelled order -> stock MUST stay 10 (no double-restore)
        $this->actingAs($this->admin())->delete("/admin/orders/{$order->id}")
            ->assertRedirect('/admin/orders');
        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
        $this->assertSame(10, $variant->fresh()->stock_qty);
    }

    public function test_uncancelling_order_rededucts_stock_and_rejects_when_insufficient(): void
    {
        $this->seed(DatabaseSeeder::class);

        $perfume = Perfume::with('variants')->where('name', 'Baccarat')->firstOrFail();
        $variant = $perfume->variants->firstWhere('size_label', '50ml');
        $variant->update(['stock_qty' => 10]);

        $order = $this->placeSampleOrder($perfume, 3);
        // Cancel -> stock back to 10
        $this->actingAs($this->admin())->put("/admin/orders/{$order->id}", [
            'status' => 'cancelled',
            'payment_method' => $order->payment_method,
            'shipping_address' => $order->shipping_address,
            'shipping_region' => $order->shipping_region,
            'shipping_city' => $order->shipping_city,
            'shipping_postal_code' => $order->shipping_postal_code,
        ])->assertRedirect();
        $this->assertSame(10, $variant->fresh()->stock_qty);

        // Lower stock to 1 -> attempting to un-cancel fails with validation error
        $variant->update(['stock_qty' => 1]);
        $this->actingAs($this->admin())->put("/admin/orders/{$order->id}", [
            'status' => 'processing',
            'payment_method' => $order->payment_method,
            'shipping_address' => $order->shipping_address,
            'shipping_region' => $order->shipping_region,
            'shipping_city' => $order->shipping_city,
            'shipping_postal_code' => $order->shipping_postal_code,
        ])->assertSessionHasErrors('status');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(1, $variant->fresh()->stock_qty);

        // Raise stock to 5 -> un-cancelling succeeds and re-deducts 3 -> stock 2
        $variant->update(['stock_qty' => 5]);
        $this->actingAs($this->admin())->put("/admin/orders/{$order->id}", [
            'status' => 'processing',
            'payment_method' => $order->payment_method,
            'shipping_address' => $order->shipping_address,
            'shipping_region' => $order->shipping_region,
            'shipping_city' => $order->shipping_city,
            'shipping_postal_code' => $order->shipping_postal_code,
        ])->assertRedirect();
        $this->assertSame('processing', $order->fresh()->status);
        $this->assertSame(2, $variant->fresh()->stock_qty);
    }

    public function test_deleting_non_cancelled_order_restores_stock(): void
    {
        $this->seed(DatabaseSeeder::class);

        $perfume = Perfume::with('variants')->where('name', 'Baccarat')->firstOrFail();
        $variant = $perfume->variants->firstWhere('size_label', '50ml');
        $variant->update(['stock_qty' => 10]);

        $order = $this->placeSampleOrder($perfume, 4);
        $this->assertSame(6, $variant->fresh()->stock_qty);

        $this->actingAs($this->admin())->delete("/admin/orders/{$order->id}")
            ->assertRedirect('/admin/orders');

        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
        $this->assertSame(10, $variant->fresh()->stock_qty);
    }

    public function test_admin_dashboard_kpis_exclude_cancelled_orders_and_report_cancelled_count(): void
    {
        $this->seed(DatabaseSeeder::class);

        $perfume = Perfume::where('name', 'Baccarat')->firstOrFail();
        $kept = $this->placeSampleOrder($perfume, 2); // 758 + 99 = 857
        $cancelled = $this->placeSampleOrder($perfume, 1);

        $this->actingAs($this->admin())->put("/admin/orders/{$cancelled->id}", [
            'status' => 'cancelled',
            'payment_method' => $cancelled->payment_method,
            'shipping_address' => $cancelled->shipping_address,
            'shipping_region' => $cancelled->shipping_region,
            'shipping_city' => $cancelled->shipping_city,
            'shipping_postal_code' => $cancelled->shipping_postal_code,
        ])->assertRedirect();

        $this->actingAs($this->admin())
            ->get('/admin')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Dashboard')
                ->where('stats.total_orders', 1)
                ->where('stats.cancelled_orders', 1)
                ->where('stats.gross_revenue', fn ($v) => (float) $v === (float) $kept->total)
            );
    }
}
