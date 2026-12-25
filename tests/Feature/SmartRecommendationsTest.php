<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Services\SmartRecommendations;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmartRecommendationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_recommendations_use_only_own_saved_categories_and_available_unsaved_products(): void
    {
        $user = $this->person();
        $other = $this->person();
        $saved = $this->product();
        $match = $this->product();
        $this->product(['stock' => 0]);
        $category = Category::create(['name' => 'Other', 'slug' => 'other', 'is_active' => true]);
        $unrelated = $this->product(['category_id' => $category->id]);
        $user->wishlistItems()->create(['product_id' => $saved->id]);
        $other->wishlistItems()->create(['product_id' => $unrelated->id]);

        $service = app(SmartRecommendations::class);
        $this->assertSame([$match->id], $service->for($user)->modelKeys());
        $this->assertEmpty($service->for($this->person()));
    }

    public function test_guest_home_has_no_personal_recommendations(): void
    {
        $this->withoutVite();
        $this->get(route('home'))->assertOk()
            ->assertViewHas('recommendations', fn ($items) => $items->isEmpty());
    }
}
