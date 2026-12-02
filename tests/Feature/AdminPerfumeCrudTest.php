<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Perfume;
use App\Models\ScentNote;
use App\Models\User;
use App\Services\CheckoutService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPerfumeCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::where('email', 'admin@fragrancelab.ph')->firstOrFail();
    }

    private function sampleVariants(): array
    {
        return [
            ['size_label' => '10ml', 'price' => 149, 'unit_cost' => 65, 'stock_qty' => 40],
            ['size_label' => '30ml', 'price' => 299, 'unit_cost' => 135, 'stock_qty' => 30],
            ['size_label' => '50ml', 'price' => 399, 'unit_cost' => 180, 'stock_qty' => 25],
        ];
    }

    public function test_admin_can_create_perfume_with_variants_scent_notes_and_image_upload(): void
    {
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');

        $noteIds = ScentNote::whereIn('name', ['Citrus', 'Woody'])->pluck('id')->all();
        // Use a minimal valid 1x1 PNG byte string so GD extension is not required
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $file = UploadedFile::fake()->createWithContent('velvet-oud.png', $pngBytes);

        $response = $this->actingAs($this->admin())->post('/admin/perfumes', [
            'name' => 'Velvet Oud',
            'gender' => 'all',
            'inspired_by' => 'Tom Ford Oud Wood',
            'description' => 'Warm smoky oud with bright citrus top notes.',
            'is_best_seller' => true,
            'is_new_arrival' => true,
            'is_active' => true,
            'scent_note_ids' => $noteIds,
            'variants' => $this->sampleVariants(),
            'image' => $file,
        ]);

        $response->assertRedirect('/admin/perfumes');

        $perfume = Perfume::with(['scentNotes', 'variants'])->where('name', 'Velvet Oud')->firstOrFail();
        $this->assertSame('velvet-oud', $perfume->slug);
        $this->assertCount(2, $perfume->scentNotes);
        $this->assertCount(3, $perfume->variants);
        $this->assertStringStartsWith('/storage/perfumes/', $perfume->image_path);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $perfume->image_path));

        // Immediately visible on live storefront
        $this->get('/shop?q=Velvet')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->has('perfumes', 1)
                ->where('perfumes.0.name', 'Velvet Oud')
            );
    }

    public function test_admin_can_update_perfume_variants_and_scent_notes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $perfume = Perfume::where('name', 'Baccarat')->firstOrFail();
        $noteIds = ScentNote::whereIn('name', ['Amber', 'Vanilla', 'Spicy'])->pluck('id')->all();

        $this->actingAs($this->admin())
            ->put("/admin/perfumes/{$perfume->id}", [
                'name' => 'Baccarat Reserve',
                'gender' => 'all',
                'inspired_by' => 'MFK Baccarat Rouge 540 Extrait',
                'description' => 'Updated description',
                'is_best_seller' => true,
                'is_new_arrival' => false,
                'is_active' => true,
                'scent_note_ids' => $noteIds,
                'variants' => [
                    ['size_label' => '10ml', 'price' => 159, 'unit_cost' => 70, 'stock_qty' => 20],
                    ['size_label' => '30ml', 'price' => 309, 'unit_cost' => 140, 'stock_qty' => 15],
                    ['size_label' => '50ml', 'price' => 429, 'unit_cost' => 195, 'stock_qty' => 10],
                ],
            ])
            ->assertRedirect('/admin/perfumes');

        $perfume->refresh()->load(['scentNotes', 'variants']);
        $this->assertSame('Baccarat Reserve', $perfume->name);
        $this->assertCount(3, $perfume->scentNotes);
        $this->assertEquals(429.00, (float) $perfume->variants->firstWhere('size_label', '50ml')->price);
    }

    public function test_admin_soft_delete_hides_perfume_from_storefront_while_preserving_order_items(): void
    {
        $this->seed(DatabaseSeeder::class);

        $perfume = Perfume::where('name', 'Royale')->firstOrFail();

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
            'items' => [['perfume_id' => $perfume->id, 'size_label' => '50ml', 'quantity' => 2]],
        ]);

        $this->actingAs($this->admin())
            ->delete("/admin/perfumes/{$perfume->id}")
            ->assertRedirect('/admin/perfumes');

        $this->assertSoftDeleted('perfumes', ['id' => $perfume->id]);

        // Hidden from storefront
        $this->get('/shop?q=Royale')
            ->assertOk()
            ->assertInertia(fn ($page) => $page->has('perfumes', 0));

        // Order history preserved intact
        $order = Order::with('items')->firstOrFail();
        $this->assertSame('Royale', $order->items[0]->perfume_name);
        $this->assertEquals(379.00, (float) $order->items[0]->unit_price);
        $this->assertEquals(758.00, (float) $order->items[0]->line_total);
    }

    public function test_admin_can_create_perfume_reusing_name_of_soft_deleted_perfume_with_unique_slug(): void
    {
        $this->seed(DatabaseSeeder::class);

        $original = Perfume::where('name', 'Royale')->firstOrFail();
        $this->actingAs($this->admin())->delete("/admin/perfumes/{$original->id}")->assertRedirect();

        $noteIds = ScentNote::whereIn('name', ['Fruity', 'Woody'])->pluck('id')->all();

        $this->actingAs($this->admin())->post('/admin/perfumes', [
            'name' => 'Royale',
            'gender' => 'him',
            'inspired_by' => 'Creed Aventus 2026 Batch',
            'is_best_seller' => false,
            'is_new_arrival' => true,
            'is_active' => true,
            'scent_note_ids' => $noteIds,
            'variants' => $this->sampleVariants(),
        ])->assertRedirect('/admin/perfumes');

        $allRoyales = Perfume::withTrashed()->where('name', 'Royale')->get();
        $this->assertCount(2, $allRoyales);
        $this->assertNotSame($allRoyales[0]->slug, $allRoyales[1]->slug);

        $this->get('/shop?q=Royale')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->has('perfumes', 1)
                ->where('perfumes.0.inspired_by', 'Creed Aventus 2026 Batch')
            );
    }

    public function test_admin_can_create_perfume_with_long_name_without_sku_collision(): void
    {
        $this->seed(DatabaseSeeder::class);

        $noteIds = ScentNote::whereIn('name', ['Amber', 'Woody'])->pluck('id')->all();
        $longName = 'Maison Royale Reserve Limited Edition Extrait De Parfum Intense Collection';

        $this->actingAs($this->admin())->post('/admin/perfumes', [
            'name' => $longName,
            'gender' => 'all',
            'inspired_by' => 'Private Blend Luxury Edition',
            'is_best_seller' => false,
            'is_new_arrival' => true,
            'is_active' => true,
            'scent_note_ids' => $noteIds,
            'variants' => $this->sampleVariants(),
        ])->assertRedirect('/admin/perfumes');

        $perfume = Perfume::with('variants')->where('name', $longName)->firstOrFail();
        $skus = $perfume->variants->pluck('sku')->all();
        $this->assertCount(3, array_unique($skus));
        foreach ($skus as $sku) {
            $this->assertLessThanOrEqual(60, strlen($sku));
        }
    }
}
