<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GiftComparisonTest extends TestCase
{
    use RefreshDatabase;

    public function test_comparison_only_includes_available_selected_products(): void
    {
        $this->withoutVite();
        $first = $this->product(['price' => '10.000']);
        $second = $this->product(['price' => '20.000']);
        $unavailable = $this->product(['stock' => 0]);
        $this->product();

        $this->get(route('gift-comparison.index', ['products' => [$second->id, $unavailable->id, $first->id]]))
            ->assertOk()->assertViewHas('products', fn ($products) => $products->modelKeys() === [$first->id, $second->id])
            ->assertViewHas('missing', 1);
    }

    public function test_comparison_rejects_excess_and_duplicate_ids(): void
    {
        $this->from(route('gift-comparison.index'))->get(route('gift-comparison.index', ['products' => [1, 2, 3, 4, 5]]))
            ->assertRedirect(route('gift-comparison.index'))->assertSessionHasErrors('products');
        $this->from(route('gift-comparison.index'))->get(route('gift-comparison.index', ['products' => [1, 1]]))
            ->assertRedirect(route('gift-comparison.index'))->assertSessionHasErrors('products.0');
    }
    public function test_comparison_rejects_malformed_product_ids(): void
    {
        $this->from(route('gift-comparison.index'))
            ->get(route('gift-comparison.index', ['products' => 'invalid']))
            ->assertRedirect(route('gift-comparison.index'))->assertSessionHasErrors('products');
        $this->from(route('gift-comparison.index'))
            ->get(route('gift-comparison.index', ['products' => [0, 'invalid']]))
            ->assertRedirect(route('gift-comparison.index'))->assertSessionHasErrors(['products.0', 'products.1']);
    }
}
