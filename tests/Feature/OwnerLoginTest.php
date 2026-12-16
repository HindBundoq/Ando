<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_owner_login_page_is_public(): void
    {
        $this->get('/vendor/login')->assertOk()->assertSee('تسجيل دخول صاحب المتجر');
    }

    public function test_personal_account_can_use_owner_login_with_same_credentials(): void
    {
        $user = User::factory()->create(['email' => 'demo-owner@example.com']);

        $this->post('/vendor/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('vendor.application'));
        $this->assertAuthenticatedAs($user);
        $this->get('/wishlist')->assertOk();
    }

    public function test_approved_owner_is_directed_to_dashboard(): void
    {
        $user = User::factory()->create();
        $store = $user->store()->create([
            'name' => 'Demo Store', 'slug' => 'demo-store',
            'phone' => '0790000000', 'governorate' => 'Amman', 'address' => 'Amman',
        ]);
        $store->forceFill(['status' => 'approved', 'subscription_ends_at' => now()->addMonth()])->save();

        $this->post('/vendor/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('vendor.dashboard'));
    }

    public function test_invalid_password_does_not_authenticate(): void
    {
        $user = User::factory()->create();
        $this->from('/vendor/login')->post('/vendor/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_login_ignores_personal_only_intended_url(): void
    {
        $admin = User::factory()->admin()->create();
        $this->withSession(['url.intended' => url('/home')])
            ->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard', absolute: false));
        $this->get('/dashboard')->assertRedirect(route('admin.dashboard'));
    }
}
