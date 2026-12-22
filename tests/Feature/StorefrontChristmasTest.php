<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontChristmasTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_personal_pages_share_the_festive_layout(): void
    {
        $this->withoutVite();

        $this->withSession(['locale' => 'ar'])->get(route('home'))
            ->assertOk()
            ->assertSee('christmas-storefront', false)
            ->assertSee('data-storefront-snow', false)
            ->assertSee('data-snow-toggle', false)
            ->assertSee('تساقط الثلج');

        $this->actingAs($this->person())->withSession(['locale' => 'en'])
            ->get(route('wishlist.index'))
            ->assertOk()
            ->assertSee('data-storefront-snow', false)
            ->assertSee('Falling snow');
    }

    public function test_catalog_and_wishlist_products_share_the_gift_ribbon(): void
    {
        $this->withoutVite();

        $product = $this->product();
        $user = $this->person();
        $user->wishlistItems()->create(['product_id' => $product->id]);

        $this->get(route('home'))->assertOk()->assertSee('festive-gift-ribbon', false);
        $this->get(route('products.index'))->assertOk()->assertSee('festive-gift-ribbon', false);

        $this->actingAs($user)->get(route('wishlist.index'))
            ->assertOk()
            ->assertSee('festive-gift-ribbon', false)
            ->assertSee(route('wishlist.destroy', $user->wishlistItems()->first()), false);
    }
}
