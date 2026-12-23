<?php

namespace Tests\Feature;

use App\Models\WishlistCollection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssistantWishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_confirm_a_private_list(): void
    {
        $user = $this->person();
        $product = $this->product();
        $message = $user->aiMessages()->create(['role' => 'assistant', 'content' => 'Gift', 'product_ids' => [$product->id]]);
        $this->actingAs($user)->post(route('chat.wishlist.store', $message->id), [
            'name' => 'Birthday', 'visibility' => 'private', 'product_ids' => [$product->id],
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('wishlist_collections', ['user_id' => $user->id, 'name' => 'Birthday', 'visibility' => 'private']);
        $this->assertDatabaseHas('wishlist_items', ['user_id' => $user->id, 'product_id' => $product->id, 'wishlist_collection_id' => WishlistCollection::firstOrFail()->id]);
    }

    public function test_other_users_cannot_save_a_recommendation(): void
    {
        $product = $this->product();
        $message = $this->person()->aiMessages()->create(['role' => 'assistant', 'content' => 'Gift', 'product_ids' => [$product->id]]);
        $this->actingAs($this->person())->post(route('chat.wishlist.store', $message->id), [
            'name' => 'Birthday', 'visibility' => 'private', 'product_ids' => [$product->id],
        ])->assertNotFound();
        $this->assertDatabaseCount('wishlist_collections', 0);
    }

    public function test_unrecommended_products_are_rejected(): void
    {
        $user = $this->person();
        $message = $user->aiMessages()->create(['role' => 'assistant', 'content' => 'Gift', 'product_ids' => [$this->product()->id]]);
        $this->actingAs($user)->post(route('chat.wishlist.store', $message->id), [
            'name' => 'Birthday', 'visibility' => 'private', 'product_ids' => [$this->product()->id],
        ])->assertSessionHasErrors('wishlist');
        $this->assertDatabaseCount('wishlist_collections', 0);
    }
}
