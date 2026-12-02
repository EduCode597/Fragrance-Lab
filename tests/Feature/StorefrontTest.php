<?php

namespace Tests\Feature;

use App\Models\Perfume;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_displays_best_sellers_new_arrivals_and_live_scent_note_counts(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Storefront/Home')
                ->has('slides', 3)
                ->has('bestSellers', 9)
                ->has('newArrivals', 6)
                ->has('scentNotes', 15)
            );
    }

    public function test_shop_filters_by_gender_note_collection_search_and_excludes_inactive_or_deleted(): void
    {
        $this->seed(DatabaseSeeder::class);

        Perfume::where('name', 'Savage Man')->firstOrFail()->update(['is_active' => false]);
        Perfume::where('name', 'Eroic')->firstOrFail()->delete();

        $this->get('/shop?g=him')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Storefront/Shop')
                ->has('perfumes', 24)
            );

        $this->get('/shop?note=Vanilla&q=Black')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->has('perfumes', 1)
                ->where('perfumes.0.name', 'Black Vanilla')
            );

        $this->get('/shop?col=best')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->has('perfumes', 8)
            );
    }

    public function test_search_api_returns_top_five_active_matches(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->getJson('/api/search?q=floral')
            ->assertOk()
            ->assertJsonCount(5)
            ->assertJsonStructure([['id', 'name', 'slug', 'min_price']]);
    }

    public function test_cart_and_about_pages_render_inertia_components(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/cart')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Storefront/Cart')
                ->has('catalogIndex', 82)
            );

        $this->get('/about')
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('Storefront/About'));
    }
}
