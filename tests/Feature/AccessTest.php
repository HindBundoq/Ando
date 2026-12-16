<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_role_only_reaches_its_own_area(): void
    {
        $user = User::factory()->create();
        $vendor = User::factory()->vendor()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/vendor')->assertForbidden();
        $this->actingAs($vendor)->get('/admin')->assertForbidden();
        $this->actingAs($vendor)->get('/wishlist')->assertForbidden();
        $this->actingAs($admin)->get('/wishlist')->assertForbidden();
    }

    public function test_email_verification_is_still_required_for_privileged_areas(): void
    {
        $vendor = User::factory()->vendor()->unverified()->create();
        $admin = User::factory()->admin()->unverified()->create();
        $user = User::factory()->unverified()->create();

        $this->actingAs($vendor)->get('/vendor')->assertRedirect(route('verification.notice'));
        $this->actingAs($admin)->get('/admin')->assertRedirect(route('verification.notice'));
        $this->actingAs($user)->get('/vendor')->assertForbidden();
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_dashboard_redirects_by_role(): void
    {
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertRedirect(route('feed'));
        $this->actingAs(User::factory()->admin()->create())->get('/dashboard')->assertRedirect(route('admin.dashboard'));
    }

    public function test_deactivated_users_are_logged_out(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['is_active' => false])->save();

        $this->actingAs($user)->get('/home')->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
