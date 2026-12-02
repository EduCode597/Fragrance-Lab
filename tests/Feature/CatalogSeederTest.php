<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Perfume;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoOrderSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_seeder_populates_exact_repository_catalog_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('scent_notes', 15);
        $this->assertDatabaseCount('perfumes', 82);
        $this->assertDatabaseCount('perfume_variants', 246);
        $this->assertSame(26, Perfume::where('gender', 'him')->count());
        $this->assertSame(33, Perfume::where('gender', 'her')->count());
        $this->assertSame(23, Perfume::where('gender', 'all')->count());
        $this->assertSame(9, Perfume::where('is_best_seller', true)->count());
        $this->assertSame(6, Perfume::where('is_new_arrival', true)->count());
        $this->assertDatabaseHas('users', [
            'email' => 'admin@fragrancelab.ph',
            'is_admin' => true,
        ]);
        $this->assertDatabaseHas('perfume_variants', [
            'size_label' => '10ml',
            'price' => 129.00,
        ]);
        $this->assertDatabaseHas('perfume_variants', [
            'size_label' => '30ml',
            'price' => 279.00,
        ]);
        $this->assertDatabaseHas('perfume_variants', [
            'size_label' => '50ml',
            'price' => 379.00,
        ]);
    }

    public function test_demo_order_seeder_creates_orders_across_regions_and_statuses(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DemoOrderSeeder::class);

        $this->assertGreaterThanOrEqual(25, Order::count());
        $this->assertGreaterThan(0, OrderItem::count());
        $this->assertGreaterThanOrEqual(5, Order::distinct('shipping_region')->count('shipping_region'));
    }

    public function test_orders_migration_uses_datetime_for_placed_at_to_prevent_mariadb_on_update_overwrite(): void
    {
        $migrationSql = file_get_contents(database_path('migrations/2026_12_02_000007_create_orders_table.php'));
        $this->assertIsString($migrationSql);
        $this->assertStringContainsString("dateTime('placed_at')", $migrationSql);
        $this->assertStringNotContainsString("timestamp('placed_at')", $migrationSql);
    }
}
