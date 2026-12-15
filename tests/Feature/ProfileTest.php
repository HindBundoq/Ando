<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_page_is_displayed(): void
    {
        $this->actingAs(User::factory()->create())->get('/settings')->assertOk();
    }

    public function test_settings_can_be_updated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch('/settings', [
            'first_name' => 'Lina', 'last_name' => 'Haddad', 'username' => 'lina_h', 'email' => 'lina@example.com',
            'phone' => '+962 79 555 1234', 'governorate' => 'Amman', 'address' => 'Khalda', 'wishlist_visibility' => 'followers',
        ])->assertSessionHasNoErrors()->assertRedirect('/settings');

        $user->refresh();
        $this->assertSame('lina_h', $user->username);
        $this->assertSame('followers', $user->wishlist_visibility);
        $this->assertNull($user->email_verified_at);
        $this->assertTrue($user->canReceiveGifts());
    }

    public function test_role_cannot_be_changed_through_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch('/settings', [
            'first_name' => 'A', 'last_name' => 'B', 'username' => $user->username, 'email' => $user->email,
            'wishlist_visibility' => 'public', 'role' => 'admin', 'is_active' => 0,
        ]);

        $this->assertSame('user', $user->fresh()->role);
        $this->assertTrue($user->fresh()->is_active);
    }
}
