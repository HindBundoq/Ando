<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GlobalSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_only_returns_available_products_and_selling_stores(): void
    {
        $available = $this->product(['name' => 'Search Rose']);
        $unavailable = $this->product(['name' => 'Search Rose Sold Out', 'stock' => 0]);
        $available->store->update(['name' => 'Search Store']);
        $unavailable->store->forceFill(['name' => 'Search Closed Store', 'status' => 'suspended'])->save();

        $this->getJson(route('search.index', ['q' => 'Search', 'type' => 'products']))
            ->assertOk()->assertJsonCount(1, 'results')
            ->assertJsonPath('results.0.name', 'Search Rose');

        $this->getJson(route('search.index', ['q' => 'Search', 'type' => 'stores']))
            ->assertOk()->assertJsonCount(1, 'results')
            ->assertJsonPath('results.0.name', 'Search Store');
    }

    public function test_people_search_respects_visibility_and_does_not_return_contact_details(): void
    {
        $public = $this->person(['first_name' => 'SearchPublic']);
        $restricted = $this->person(['first_name' => 'SearchRestricted', 'wishlist_visibility' => 'followers']);
        $viewer = $this->person();
        User::factory()->admin()->create(['first_name' => 'SearchAdmin']);

        $this->getJson(route('search.index', ['q' => 'Search', 'type' => 'people']))
            ->assertOk()->assertJsonCount(1, 'results')
            ->assertJsonPath('results.0.detail', '@'.$public->username)
            ->assertJsonMissingPath('results.0.email')
            ->assertJsonMissingPath('results.0.phone');

        $viewer->following()->attach($restricted->id);

        $this->actingAs($viewer)->getJson(route('search.index', ['q' => 'Search', 'type' => 'people']))
            ->assertOk()->assertJsonCount(2, 'results');
    }

    public function test_search_validates_query_and_filter(): void
    {
        $this->getJson(route('search.index', ['q' => 'a', 'type' => 'all']))
            ->assertUnprocessable()->assertJsonValidationErrors('q');

        $this->getJson(route('search.index', ['q' => 'gift', 'type' => 'invalid']))
            ->assertUnprocessable()->assertJsonValidationErrors('type');
    }
}
