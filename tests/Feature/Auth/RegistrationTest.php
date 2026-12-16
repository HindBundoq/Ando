<?php

namespace Tests\Feature\Auth;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->withoutVite();
        $response = $this->get('/register');

        $response->assertStatus(200)->assertSee('toGift');
    }

    public function test_new_users_can_register_without_email_verification(): void
    {
        $this->withoutVite();
        Notification::fake();

        $response = $this->post('/register', [
            'first_name' => 'Test', 'last_name' => 'User', 'username' => 'test_user',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
        $user = auth()->user();
        $this->assertNull($user->email_verified_at);
        Notification::assertNotSentTo($user, VerifyEmail::class);

        $this->get('/dashboard')->assertRedirect(route('home'));
        $this->get(route('home'))->assertOk();
        $this->get(route('verification.notice'))->assertRedirect(route('dashboard'));
        $this->post(route('verification.send'))->assertRedirect(route('dashboard'));
        Notification::assertNotSentTo($user, VerifyEmail::class);
    }
}
