<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_routes_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/perfumes')->assertRedirect('/admin/login');
    }

    public function test_non_admin_user_cannot_access_admin_panel_and_gets_403(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/perfumes')->assertForbidden();
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/admin/login')
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('Admin/Login'));

        $this->post('/admin/login', [
            'email' => 'admin@fragrancelab.ph',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/admin/login', [
            'email' => 'admin@fragrancelab.ph',
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->get('/admin')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Dashboard')
                ->where('stats.active_perfumes', 82)
            );

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_non_admin_credentials_are_rejected_at_admin_login(): void
    {
        User::factory()->create([
            'email' => 'shopper@example.ph',
            'password' => Hash::make('secret123'),
            'is_admin' => false,
        ]);

        $this->post('/admin/login', [
            'email' => 'shopper@example.ph',
            'password' => 'secret123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
