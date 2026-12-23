<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GiftFinderTest extends TestCase
{
    use RefreshDatabase;

    public function test_finder_only_returns_available_gifts_within_budget(): void
    {
        $this->withoutVite();
        $match = $this->product(['price' => '10.000']);
        $this->product(['price' => '30.000']);
        $this->product(['price' => '5.000', 'stock' => 0]);

        $this->get(route('gift-finder.index', ['find' => 1, 'max' => 15]))
            ->assertOk()->assertViewHas('products', fn ($products) => $products->pluck('id')->all() === [$match->id]);
    }

    public function test_finder_rejects_negative_budget(): void
    {
        $this->from(route('gift-finder.index'))->get(route('gift-finder.index', ['find' => 1, 'max' => -1]))
            ->assertRedirect(route('gift-finder.index'))->assertSessionHasErrors('max');
    }
}
