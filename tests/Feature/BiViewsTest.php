<?php

namespace Tests\Feature;

use App\Models\Perfume;
use App\Services\CheckoutService;
use App\Services\OrderManagementService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BiViewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_bi_views_install_and_compute_reconciled_sales_profit_and_customer_metrics(): void
    {
        $this->seed(DatabaseSeeder::class);

        $baccarat = Perfume::with('variants')->where('name', 'Baccarat')->firstOrFail();
        $royale = Perfume::with('variants')->where('name', 'Royale')->firstOrFail();

        // Set clean prices/costs so 10% FLPH10 allocation is exact to the centavo
        $baccarat->variants->firstWhere('size_label', '50ml')->update(['price' => 400.00, 'unit_cost' => 150.00, 'stock_qty' => 20]);
        $royale->variants->firstWhere('size_label', '30ml')->update(['price' => 300.00, 'unit_cost' => 100.00, 'stock_qty' => 20]);

        $checkout = app(CheckoutService::class);
        $paidOrder = $checkout->placeOrder([
            'email' => 'analyst@example.ph',
            'first_name' => 'Elena',
            'last_name' => 'Cruz',
            'phone' => '09171234567',
            'shipping_address' => '100 Ayala Ave',
            'shipping_region' => 'NCR - National Capital Region',
            'shipping_city' => 'Makati',
            'shipping_postal_code' => '1200',
            'payment_method' => 'QRPh',
            'billing_same_as_shipping' => true,
            'discount_code' => 'FLPH10',
            'items' => [
                ['perfume_id' => $baccarat->id, 'size_label' => '50ml', 'quantity' => 2], // 800
                ['perfume_id' => $royale->id, 'size_label' => '30ml', 'quantity' => 1],   // 300
            ],
        ]);
        // subtotal = 1100, discount = 110 (80 on Baccarat, 30 on Royale), shipping = 99, total = 1089

        $cancelledOrder = $checkout->placeOrder([
            'email' => 'analyst@example.ph',
            'first_name' => 'Elena',
            'last_name' => 'Cruz',
            'phone' => '09171234567',
            'shipping_address' => '100 Ayala Ave',
            'shipping_region' => 'NCR - National Capital Region',
            'shipping_city' => 'Makati',
            'shipping_postal_code' => '1200',
            'payment_method' => 'Cash on delivery',
            'billing_same_as_shipping' => true,
            'items' => [
                ['perfume_id' => $royale->id, 'size_label' => '30ml', 'quantity' => 1],
            ],
        ]);

        app(OrderManagementService::class)->update($cancelledOrder, [
            'status' => 'cancelled',
            'payment_method' => $cancelledOrder->payment_method,
            'shipping_address' => $cancelledOrder->shipping_address,
            'shipping_region' => $cancelledOrder->shipping_region,
            'shipping_city' => $cancelledOrder->shipping_city,
            'shipping_postal_code' => $cancelledOrder->shipping_postal_code,
        ]);

        $this->artisan('bi:install-views')->assertExitCode(0);

        // 1. vw_bi_sales_fact retains all statuses with is_cancelled flag & exact discount/profit math
        $factRows = DB::select('SELECT * FROM vw_bi_sales_fact ORDER BY order_id, perfume_name');
        $this->assertCount(3, $factRows);

        $activeFacts = collect($factRows)->where('is_cancelled', 0);
        $cancelledFacts = collect($factRows)->where('is_cancelled', 1);
        $this->assertCount(2, $activeFacts);
        $this->assertCount(1, $cancelledFacts);

        $netRevenueSum = round($activeFacts->sum('net_line_revenue'), 2);
        $expectedNetRevenue = round((float) $paidOrder->total - (float) $paidOrder->shipping_fee, 2);
        $this->assertEquals($expectedNetRevenue, $netRevenueSum);

        $baccaratRow = $activeFacts->firstWhere('perfume_name', 'Baccarat');
        $this->assertEquals(800.00, (float) $baccaratRow->gross_line_total);
        $this->assertEquals(80.00, (float) $baccaratRow->allocated_discount);
        $this->assertEquals(720.00, (float) $baccaratRow->net_line_revenue);
        $this->assertEquals(300.00, (float) $baccaratRow->line_cost);
        $this->assertEquals(420.00, (float) $baccaratRow->estimated_profit);

        // 2. vw_bi_customers_dim excludes cancelled orders
        $customerRow = DB::selectOne('SELECT * FROM vw_bi_customers_dim WHERE email = ?', ['analyst@example.ph']);
        $this->assertNotNull($customerRow);
        $this->assertSame(1, (int) $customerRow->order_count);
        $this->assertEquals((float) $paidOrder->total, round((float) $customerRow->lifetime_spend, 2));

        // 3. vw_bi_products_dim avoids Cartesian stock inflation across 3 scent notes x 3 variants
        $productRow = DB::selectOne('SELECT * FROM vw_bi_products_dim WHERE name = ?', ['Baccarat']);
        $this->assertNotNull($productRow);
        $this->assertStringContainsString('Amber', (string) $productRow->scent_notes);
        // Baccarat variants: 10ml (50) + 30ml (50) + 50ml (20 - 2 = 18) = 118 (NOT 118 * 3 = 354!)
        $this->assertSame(118, (int) $productRow->total_stock);
    }
}
