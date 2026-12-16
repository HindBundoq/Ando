<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnifiedHomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_personal_user_share_the_same_hero_and_home_view(): void
    {
        $this->withoutVite();

        $this->withSession(['locale' => 'en'])->get(route('home'))
            ->assertOk()
            ->assertViewIs('pages.public.home')
            ->assertSee('data-nav-hero', false)
            ->assertSee('Every wish deserves a gift.')
            ->assertDontSee('id="my-activity"', false);

        $this->actingAs(User::factory()->create())->get(route('home'))
            ->assertOk()
            ->assertViewIs('pages.public.home')
            ->assertSee('data-nav-hero', false)
            ->assertSee('Every wish deserves a gift.')
            ->assertSee('id="my-activity"', false)
            ->assertSee('My wishlist');

        $this->get(route('feed'))->assertRedirect(route('home'));
    }

    public function test_vendor_does_not_receive_personal_activity(): void
    {
        $this->withoutVite();

        $this->actingAs(User::factory()->vendor()->create())->get(route('home'))
            ->assertOk()
            ->assertViewIs('pages.public.home')
            ->assertSee('data-nav-hero', false)
            ->assertDontSee('id="my-activity"', false);
    }
}
