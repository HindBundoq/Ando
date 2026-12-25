<?php

namespace Tests\Feature;

use App\Models\Occasion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OccasionBrowsingTest extends TestCase
{
    use RefreshDatabase;

    private function occasion(string $name, string $slug, bool $personal = false, bool $active = true): Occasion
    {
        return Occasion::create([
            'name' => $name,
            'slug' => $slug,
            'is_personal' => $personal,
            'date' => $personal ? null : '2026-12-25',
            'is_recurring' => false,
            'is_active' => $active,
        ]);
    }

    public function test_home_features_only_the_five_requested_occasions_in_order(): void
    {
        $this->withoutVite();

        $this->occasion('Christmas', 'christmas');
        $this->occasion('Ramadan', 'ramadan');
        $this->occasion("Mother's Day", 'mothers-day');
        $this->occasion('Eid al-Adha', 'eid-al-adha');
        $this->occasion('Eid al-Fitr', 'eid-al-fitr');
        $this->occasion('New Year', 'new-year');

        $this->get(route('home'))->assertOk()
            ->assertViewHas('publicOccasions', fn ($occasions) => $occasions->pluck('slug')->all() === [
                'ramadan', 'christmas', 'eid-al-fitr', 'eid-al-adha', 'mothers-day',
            ])
            ->assertSee('data-occasion-carousel', false)
            ->assertSee('data-occasion-track', false)
            ->assertSee('home-all-occasions', false)
            ->assertDontSee('data-hero-video-toggle', false);
    }

    public function test_occasions_directory_contains_all_active_public_occasions_and_search(): void
    {
        $this->withoutVite();

        $this->occasion('Christmas', 'christmas');
        $this->occasion('Labour Day', 'labour-day');
        $this->occasion('New Year', 'new-year');
        $this->occasion('Birthday', 'birthday', personal: true);
        $this->occasion('Inactive occasion', 'inactive-occasion', active: false);

        $this->get(route('occasions.index', ['season' => 'new-year']))->assertOk()
            ->assertViewHas('public', fn ($occasions) => $occasions->pluck('slug')->all() === ['christmas', 'new-year'])
            ->assertViewHas('selected', fn ($occasion) => $occasion->slug === 'new-year')
            ->assertSee('occasion-grid', false)
            ->assertSee('data-occasion-search', false)
            ->assertDontSee('data-occasion-carousel', false);
    }

    public function test_auth_password_fields_have_independent_visibility_controls(): void
    {
        $this->withoutVite();

        $this->get(route('register'))->assertOk()
            ->assertSee('aria-controls="f-password"', false)
            ->assertSee('aria-controls="f-password_confirmation"', false);
        $this->get(route('login'))->assertOk()
            ->assertSee('aria-controls="f-password"', false);
    }
}
