<?php

namespace Tests\Feature;

use App\Models\WishlistItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_same_product_cannot_be_wished_twice(): void
    {
        $user = $this->person();
        $product = $this->product();

        $this->actingAs($user)->post(route('wishlist.store', $product));
        $this->actingAs($user)->post(route('wishlist.store', $product))->assertSessionHasErrors();

        $this->assertSame(1, WishlistItem::count());
    }

    public function test_wishlist_limit_is_enforced(): void
    {
        config(['wishly.wishlist_limit' => 2]);
        $user = $this->person();

        foreach (range(1, 3) as $i) {
            $this->actingAs($user)->post(route('wishlist.store', $this->product()));
        }

        $this->assertSame(2, $user->wishlistItems()->count());
    }

    public function test_followers_only_wishlist_is_hidden_from_strangers(): void
    {
        $owner = $this->person(['wishlist_visibility' => 'followers']);
        $this->actingAs($owner)->post(route('wishlist.store', $this->product()));
        $follower = $this->person();
        $follower->following()->attach($owner->id);

        $this->withoutVite();
        $this->withSession(['locale' => 'en']);
        $this->actingAs($this->person())->get(route('profiles.show', $owner))->assertSee('Only followers can see this wishlist');
        $this->actingAs($follower)->get(route('profiles.show', $owner))->assertDontSee('Only followers can see this wishlist');
    }

    public function test_users_cannot_follow_themselves(): void
    {
        $user = $this->person();

        $this->actingAs($user)->post(route('follows.store', $user))->assertStatus(422);
    }
}
