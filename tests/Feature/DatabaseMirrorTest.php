<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Perfume;
use App\Models\PerfumeVariant;
use App\Models\ScentNote;
use App\Models\User;
use App\Services\CheckoutService;
use App\Services\DatabaseMirrorService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatabaseMirrorTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::where('email', 'admin@fragrancelab.ph')->firstOrFail();
    }

    /**
     * Create the 5 companion tables from `database/fragrancelab_ph updatedsql.sql`
     * WITHOUT AUTOINCREMENT (using `INT NOT NULL PRIMARY KEY` so SQLite strictly
     * rejects omitted/null IDs just like MariaDB without AUTO_INCREMENT).
     */
    private function createCompanionTables(): void
    {
        DB::statement('CREATE TABLE products (
            id INT NOT NULL PRIMARY KEY,
            name VARCHAR(150) NOT NULL,
            inspired_by VARCHAR(200) NOT NULL,
            audience VARCHAR(10) NOT NULL,
            image_url VARCHAR(1000) NULL,
            is_active TINYINT NOT NULL DEFAULT 1
        )');

        DB::statement('CREATE TABLE product_scent_notes (
            product_id INT NOT NULL,
            scent_note_id INT NOT NULL,
            PRIMARY KEY (product_id, scent_note_id)
        )');

        DB::statement('CREATE TABLE product_variants (
            id INT NOT NULL PRIMARY KEY,
            product_id INT NOT NULL,
            size_ml SMALLINT NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            stock_quantity INT NULL,
            UNIQUE (product_id, size_ml)
        )');

        DB::statement('CREATE TABLE order_addresses (
            order_id BIGINT NOT NULL,
            address_type VARCHAR(20) NOT NULL,
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            address_line1 VARCHAR(255) NOT NULL,
            address_line2 VARCHAR(255) NULL,
            region VARCHAR(100) NULL,
            city VARCHAR(100) NOT NULL,
            postal_code CHAR(4) NOT NULL,
            PRIMARY KEY (order_id, address_type)
        )');

        DB::statement("CREATE TABLE payments (
            id BIGINT NOT NULL PRIMARY KEY,
            order_id BIGINT NOT NULL,
            method VARCHAR(30) NOT NULL,
            status VARCHAR(30) NOT NULL DEFAULT 'pending',
            amount DECIMAL(10,2) NOT NULL,
            provider_reference VARCHAR(191) NULL,
            paid_at TIMESTAMP NULL
        )");
    }

    private function sampleVariants(array $overrides = []): array
    {
        return $overrides ?: [
            ['size_label' => '10ml', 'price' => 149, 'unit_cost' => 65, 'stock_qty' => 40],
            ['size_label' => '30ml', 'price' => 299, 'unit_cost' => 135, 'stock_qty' => 30],
            ['size_label' => '50ml', 'price' => 399, 'unit_cost' => 180, 'stock_qty' => 25],
        ];
    }

    public function test_admin_perfume_create_mirrors_multiple_perfumes_to_companion_tables_without_auto_increment(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->createCompanionTables();

        $noteIds = ScentNote::whereIn('name', ['Citrus', 'Woody'])->pluck('id')->all();

        $this->actingAs($this->admin())->post('/admin/perfumes', [
            'name' => 'Velvet Oud',
            'gender' => 'all',
            'inspired_by' => 'Tom Ford Oud Wood',
            'description' => 'Warm woody oud.',
            'is_best_seller' => true,
            'is_new_arrival' => false,
            'is_active' => true,
            'scent_note_ids' => $noteIds,
            'variants' => $this->sampleVariants(),
        ])->assertRedirect('/admin/perfumes');

        $this->actingAs($this->admin())->post('/admin/perfumes', [
            'name' => 'Saffron Mist',
            'gender' => 'her',
            'inspired_by' => 'Byredo Black Saffron',
            'description' => 'Bright saffron floral.',
            'is_best_seller' => false,
            'is_new_arrival' => true,
            'is_active' => true,
            'scent_note_ids' => [$noteIds[0]],
            'variants' => $this->sampleVariants(),
        ])->assertRedirect('/admin/perfumes');

        $first = Perfume::where('name', 'Velvet Oud')->firstOrFail();
        $second = Perfume::where('name', 'Saffron Mist')->firstOrFail();

        $this->assertDatabaseHas('products', [
            'id' => $first->id,
            'name' => 'Velvet Oud',
            'inspired_by' => 'Tom Ford Oud Wood',
            'audience' => 'all',
            'is_active' => 1,
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $second->id,
            'name' => 'Saffron Mist',
            'inspired_by' => 'Byredo Black Saffron',
            'audience' => 'her',
            'is_active' => 1,
        ]);

        $this->assertSame(3, DB::table('product_variants')->where('product_id', $first->id)->count());
        $this->assertSame(3, DB::table('product_variants')->where('product_id', $second->id)->count());
        $this->assertDatabaseHas('product_variants', [
            'product_id' => $first->id,
            'size_ml' => 50,
            'price' => 399.00,
            'stock_quantity' => 25,
        ]);

        $this->assertSame(2, DB::table('product_scent_notes')->where('product_id', $first->id)->count());
        $this->assertSame(1, DB::table('product_scent_notes')->where('product_id', $second->id)->count());
    }

    public function test_admin_perfume_update_mirrors_changes_and_prunes_removed_variants(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->createCompanionTables();

        $initialNotes = ScentNote::whereIn('name', ['Citrus', 'Woody'])->pluck('id')->all();
        $updatedNotes = ScentNote::whereIn('name', ['Amber', 'Vanilla', 'Spicy'])->pluck('id')->all();

        $this->actingAs($this->admin())->post('/admin/perfumes', [
            'name' => 'Amber Cloud',
            'gender' => 'all',
            'inspired_by' => 'Original Scent',
            'is_active' => true,
            'scent_note_ids' => $initialNotes,
            'variants' => $this->sampleVariants(),
        ])->assertRedirect('/admin/perfumes');

        $perfume = Perfume::where('name', 'Amber Cloud')->firstOrFail();

        $this->actingAs($this->admin())->put("/admin/perfumes/{$perfume->id}", [
            'name' => 'Amber Cloud Intense',
            'gender' => 'her',
            'inspired_by' => 'Updated Inspiration',
            'is_active' => false,
            'scent_note_ids' => $updatedNotes,
            'variants' => [
                ['size_label' => '10ml', 'price' => 159, 'unit_cost' => 70, 'stock_qty' => 12],
                ['size_label' => '50ml', 'price' => 449, 'unit_cost' => 190, 'stock_qty' => 8],
            ],
        ])->assertRedirect('/admin/perfumes');

        $this->assertDatabaseHas('products', [
            'id' => $perfume->id,
            'name' => 'Amber Cloud Intense',
            'inspired_by' => 'Updated Inspiration',
            'audience' => 'her',
            'is_active' => 0,
        ]);

        $this->assertSame(3, DB::table('product_scent_notes')->where('product_id', $perfume->id)->count());
        foreach ($updatedNotes as $noteId) {
            $this->assertDatabaseHas('product_scent_notes', [
                'product_id' => $perfume->id,
                'scent_note_id' => $noteId,
            ]);
        }

        $variants = DB::table('product_variants')->where('product_id', $perfume->id)->orderBy('size_ml')->get();
        $this->assertCount(2, $variants);
        $this->assertSame([10, 50], $variants->pluck('size_ml')->map(fn ($v) => (int) $v)->all());
        $this->assertEquals(449.00, (float) $variants->firstWhere('size_ml', 50)->price);
        $this->assertSame(8, (int) $variants->firstWhere('size_ml', 50)->stock_quantity);
    }

    public function test_admin_perfume_delete_soft_deletes_perfume_hard_deletes_product_and_allows_recreate(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->createCompanionTables();

        $noteIds = ScentNote::whereIn('name', ['Fruity', 'Woody'])->pluck('id')->all();

        $this->actingAs($this->admin())->post('/admin/perfumes', [
            'name' => 'Royal Amber',
            'gender' => 'him',
            'inspired_by' => 'Creed Aventus',
            'is_active' => true,
            'scent_note_ids' => $noteIds,
            'variants' => $this->sampleVariants(),
        ])->assertRedirect('/admin/perfumes');

        $perfume = Perfume::where('name', 'Royal Amber')->firstOrFail();

        app(CheckoutService::class)->placeOrder([
            'email' => 'buyer@example.ph',
            'first_name' => 'Ana',
            'last_name' => 'Reyes',
            'phone' => '09171234567',
            'shipping_address' => '10 Ayala Ave',
            'shipping_region' => 'NCR - National Capital Region',
            'shipping_city' => 'Makati',
            'shipping_postal_code' => '1200',
            'payment_method' => 'QRPh',
            'billing_same_as_shipping' => true,
            'items' => [['perfume_id' => $perfume->id, 'size_label' => '50ml', 'quantity' => 1]],
        ]);

        $this->actingAs($this->admin())
            ->delete("/admin/perfumes/{$perfume->id}")
            ->assertRedirect('/admin/perfumes');

        $this->assertSoftDeleted('perfumes', ['id' => $perfume->id]);
        $this->assertDatabaseHas('order_items', ['perfume_id' => $perfume->id, 'perfume_name' => 'Royal Amber']);
        $this->assertDatabaseMissing('products', ['id' => $perfume->id]);
        $this->assertSame(0, DB::table('product_variants')->where('product_id', $perfume->id)->count());
        $this->assertSame(0, DB::table('product_scent_notes')->where('product_id', $perfume->id)->count());

        // Re-create perfume with the same name -> succeeds with a brand-new ID in both tables
        $this->actingAs($this->admin())->post('/admin/perfumes', [
            'name' => 'Royal Amber',
            'gender' => 'him',
            'inspired_by' => 'Creed Aventus 2026',
            'is_active' => true,
            'scent_note_ids' => $noteIds,
            'variants' => $this->sampleVariants(),
        ])->assertRedirect('/admin/perfumes');

        $recreated = Perfume::where('name', 'Royal Amber')->firstOrFail();
        $this->assertNotSame($perfume->id, $recreated->id);
        $this->assertDatabaseHas('products', [
            'id' => $recreated->id,
            'name' => 'Royal Amber',
            'inspired_by' => 'Creed Aventus 2026',
        ]);
    }

    public function test_sync_perfume_handles_product_variant_id_collision_with_max_id_fallback(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->createCompanionTables();

        $nextVariantId = ((int) PerfumeVariant::max('id')) + 1;
        DB::table('product_variants')->insert([
            'id' => $nextVariantId,
            'product_id' => 1,
            'size_ml' => 99,
            'price' => 999.00,
            'stock_quantity' => 7,
        ]);

        $noteIds = ScentNote::whereIn('name', ['Citrus'])->pluck('id')->all();

        $this->actingAs($this->admin())->post('/admin/perfumes', [
            'name' => 'Collision Proof',
            'gender' => 'all',
            'inspired_by' => 'Test Inspiration',
            'is_active' => true,
            'scent_note_ids' => $noteIds,
            'variants' => $this->sampleVariants(),
        ])->assertRedirect('/admin/perfumes');

        // Pre-existing row untouched
        $this->assertDatabaseHas('product_variants', [
            'id' => $nextVariantId,
            'product_id' => 1,
            'size_ml' => 99,
            'stock_quantity' => 7,
        ]);

        $perfume = Perfume::where('name', 'Collision Proof')->firstOrFail();
        $mirrored = DB::table('product_variants')->where('product_id', $perfume->id)->get();
        $this->assertCount(3, $mirrored);
        $this->assertFalse($mirrored->pluck('id')->contains($nextVariantId));
    }

    public function test_checkout_mirrors_stock_addresses_and_payments_across_multiple_orders(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->createCompanionTables();

        $baccarat = Perfume::with(['scentNotes', 'variants'])->where('name', 'Baccarat')->firstOrFail();
        app(DatabaseMirrorService::class)->syncPerfume($baccarat);

        $this->post('/checkout', [
            'email' => 'juan@example.ph',
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'phone' => '09171234567',
            'newsletter_opt_in' => true,
            'shipping_address' => '123 Mabini St',
            'shipping_apt' => 'Unit 4B',
            'shipping_region' => 'Region IV-A - CALABARZON',
            'shipping_city' => 'Lipa',
            'shipping_postal_code' => '4217',
            'payment_method' => 'QRPh',
            'billing_same_as_shipping' => true,
            'items' => [['perfume_id' => $baccarat->id, 'size_label' => '50ml', 'quantity' => 2]],
        ])->assertRedirect();

        $this->post('/checkout', [
            'email' => 'maria@example.ph',
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'phone' => '09181234567',
            'newsletter_opt_in' => false,
            'shipping_address' => '88 Ayala Ave',
            'shipping_region' => 'NCR - National Capital Region',
            'shipping_city' => 'Makati',
            'shipping_postal_code' => '1200',
            'payment_method' => 'Credit or debit card',
            'billing_same_as_shipping' => false,
            'billing_address' => '55 Ortigas Center',
            'billing_city' => 'Pasig',
            'billing_postal_code' => '1605',
            'items' => [['perfume_id' => $baccarat->id, 'size_label' => '50ml', 'quantity' => 1]],
        ])->assertRedirect();

        $orders = Order::orderBy('id')->get();
        $this->assertCount(2, $orders);

        $variant50 = $baccarat->variants->firstWhere('size_label', '50ml')->fresh();
        $this->assertSame(47, $variant50->stock_qty);
        $this->assertDatabaseHas('product_variants', [
            'product_id' => $baccarat->id,
            'size_ml' => 50,
            'stock_quantity' => 47,
        ]);

        // Order 1 addresses (billing matches shipping)
        $this->assertDatabaseHas('order_addresses', [
            'order_id' => $orders[0]->id,
            'address_type' => 'shipping',
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'address_line1' => '123 Mabini St',
            'address_line2' => 'Unit 4B',
            'city' => 'Lipa',
            'postal_code' => '4217',
        ]);
        $this->assertDatabaseHas('order_addresses', [
            'order_id' => $orders[0]->id,
            'address_type' => 'billing',
            'address_line1' => '123 Mabini St',
            'city' => 'Lipa',
            'postal_code' => '4217',
        ]);

        // Order 2 addresses (distinct billing)
        $this->assertDatabaseHas('order_addresses', [
            'order_id' => $orders[1]->id,
            'address_type' => 'billing',
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'address_line1' => '55 Ortigas Center',
            'city' => 'Pasig',
            'postal_code' => '1605',
        ]);

        // Payments created with distinct positive IDs (no AUTO_INCREMENT)
        $payments = DB::table('payments')->orderBy('id')->get();
        $this->assertCount(2, $payments);
        $this->assertGreaterThan(0, (int) $payments[0]->id);
        $this->assertNotSame((int) $payments[0]->id, (int) $payments[1]->id);
        $this->assertSame('qrph', $payments[0]->method);
        $this->assertSame('pending', $payments[0]->status);
        $this->assertEquals((float) $orders[0]->total, (float) $payments[0]->amount);
        $this->assertSame('card', $payments[1]->method);
        $this->assertSame('pending', $payments[1]->status);
        $this->assertEquals((float) $orders[1]->total, (float) $payments[1]->amount);
    }

    public function test_admin_order_update_backfills_missing_companion_rows_and_syncs_status_and_stock(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->createCompanionTables();

        $baccarat = Perfume::with(['scentNotes', 'variants'])->where('name', 'Baccarat')->firstOrFail();
        $variant50 = $baccarat->variants->firstWhere('size_label', '50ml');
        $variant50->update(['stock_qty' => 20]);
        app(DatabaseMirrorService::class)->syncPerfume($baccarat->fresh(['scentNotes', 'variants']));

        // Simulate a pre-existing demo order from the SQL dump (no order_addresses / payments rows yet)
        $customer = Customer::create([
            'email' => 'demo@example.ph',
            'first_name' => 'Carlo',
            'last_name' => 'Mendoza',
            'phone' => '09171234567',
        ]);
        $order = Order::create([
            'order_number' => 'FLPH-DEMO-9999',
            'customer_id' => $customer->id,
            'status' => 'pending',
            'payment_method' => 'QRPh',
            'subtotal' => 758.00,
            'discount_amount' => 0.00,
            'shipping_fee' => 99.00,
            'total' => 857.00,
            'shipping_address' => '10 Rizal St',
            'shipping_region' => 'NCR - National Capital Region',
            'shipping_city' => 'Manila',
            'shipping_postal_code' => '1000',
            'billing_same_as_shipping' => true,
            'placed_at' => now(),
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'perfume_id' => $baccarat->id,
            'perfume_variant_id' => $variant50->id,
            'perfume_name' => $baccarat->name,
            'gender' => $baccarat->gender,
            'size_label' => '50ml',
            'quantity' => 3,
            'unit_price' => 379.00,
            'unit_cost' => 170.00,
            'line_total' => 1137.00,
        ]);

        // Update to delivered + Cash on delivery -> backfills shipping address & payment as paid
        $this->actingAs($this->admin())->put("/admin/orders/{$order->id}", [
            'status' => 'delivered',
            'payment_method' => 'Cash on delivery',
            'shipping_address' => '99 Taft Ave',
            'shipping_apt' => 'Floor 3',
            'shipping_region' => 'NCR - National Capital Region',
            'shipping_city' => 'Pasay',
            'shipping_postal_code' => '1300',
            'notes' => 'Delivered',
        ])->assertRedirect("/admin/orders/{$order->id}");

        $this->assertDatabaseHas('order_addresses', [
            'order_id' => $order->id,
            'address_type' => 'shipping',
            'address_line1' => '99 Taft Ave',
            'city' => 'Pasay',
            'postal_code' => '1300',
        ]);
        $payment = DB::table('payments')->where('order_id', $order->id)->first();
        $this->assertNotNull($payment);
        $this->assertSame('cash_on_delivery', $payment->method);
        $this->assertSame('paid', $payment->status);
        $this->assertNotNull($payment->paid_at);

        // Cancel -> restores stock in both perfume_variants and product_variants, marks payment cancelled
        $this->actingAs($this->admin())->put("/admin/orders/{$order->id}", [
            'status' => 'cancelled',
            'payment_method' => 'Cash on delivery',
            'shipping_address' => '99 Taft Ave',
            'shipping_region' => 'NCR - National Capital Region',
            'shipping_city' => 'Pasay',
            'shipping_postal_code' => '1300',
        ])->assertRedirect();

        $this->assertSame(23, $variant50->fresh()->stock_qty);
        $this->assertDatabaseHas('product_variants', [
            'product_id' => $baccarat->id,
            'size_ml' => 50,
            'stock_quantity' => 23,
        ]);
        $payment = DB::table('payments')->where('order_id', $order->id)->first();
        $this->assertSame('cancelled', $payment->status);
        $this->assertNull($payment->paid_at);

        // Un-cancel to processing -> re-deducts stock in both tables, marks payment paid
        $this->actingAs($this->admin())->put("/admin/orders/{$order->id}", [
            'status' => 'processing',
            'payment_method' => 'QRPh',
            'shipping_address' => '99 Taft Ave',
            'shipping_region' => 'NCR - National Capital Region',
            'shipping_city' => 'Pasay',
            'shipping_postal_code' => '1300',
        ])->assertRedirect();

        $this->assertSame(20, $variant50->fresh()->stock_qty);
        $this->assertDatabaseHas('product_variants', [
            'product_id' => $baccarat->id,
            'size_ml' => 50,
            'stock_quantity' => 20,
        ]);
        $payment = DB::table('payments')->where('order_id', $order->id)->first();
        $this->assertSame('qrph', $payment->method);
        $this->assertSame('paid', $payment->status);
        $this->assertNotNull($payment->paid_at);
    }

    public function test_admin_order_delete_removes_companion_rows_and_restores_product_variant_stock(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->createCompanionTables();

        $baccarat = Perfume::with(['scentNotes', 'variants'])->where('name', 'Baccarat')->firstOrFail();
        app(DatabaseMirrorService::class)->syncPerfume($baccarat);

        $this->post('/checkout', [
            'email' => 'delete-me@example.ph',
            'first_name' => 'Lea',
            'last_name' => 'Cruz',
            'phone' => '09171234567',
            'shipping_address' => '12 Main St',
            'shipping_region' => 'NCR - National Capital Region',
            'shipping_city' => 'Makati',
            'shipping_postal_code' => '1200',
            'payment_method' => 'QRPh',
            'billing_same_as_shipping' => true,
            'items' => [['perfume_id' => $baccarat->id, 'size_label' => '50ml', 'quantity' => 2]],
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertDatabaseHas('product_variants', [
            'product_id' => $baccarat->id,
            'size_ml' => 50,
            'stock_quantity' => 48,
        ]);

        $this->actingAs($this->admin())
            ->delete("/admin/orders/{$order->id}")
            ->assertRedirect('/admin/orders');

        $this->assertSame(0, DB::table('order_addresses')->where('order_id', $order->id)->count());
        $this->assertSame(0, DB::table('payments')->where('order_id', $order->id)->count());
        $this->assertDatabaseHas('product_variants', [
            'product_id' => $baccarat->id,
            'size_ml' => 50,
            'stock_quantity' => 50,
        ]);
    }

    public function test_order_address_mirror_safely_truncates_city_and_region_to_100_chars(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->createCompanionTables();

        $customer = Customer::create([
            'email' => 'long@example.ph',
            'first_name' => 'Long',
            'last_name' => 'Address',
            'phone' => '09171234567',
        ]);

        $longRegion = str_repeat('R', 115);
        $longCity = str_repeat('C', 115);

        $order = Order::create([
            'order_number' => 'FLPH-LONG-0001',
            'customer_id' => $customer->id,
            'status' => 'pending',
            'payment_method' => 'QRPh',
            'subtotal' => 379.00,
            'discount_amount' => 0.00,
            'shipping_fee' => 99.00,
            'total' => 478.00,
            'shipping_address' => '1 Long St',
            'shipping_region' => $longRegion,
            'shipping_city' => $longCity,
            'shipping_postal_code' => '1200',
            'billing_same_as_shipping' => true,
            'placed_at' => now(),
        ]);

        app(DatabaseMirrorService::class)->syncOrderCreated($order);

        $row = DB::table('order_addresses')
            ->where('order_id', $order->id)
            ->where('address_type', 'shipping')
            ->first();

        $this->assertNotNull($row);
        $this->assertSame(100, mb_strlen($row->region));
        $this->assertSame(100, mb_strlen($row->city));
    }
}
