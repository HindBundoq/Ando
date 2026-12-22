<?php

namespace Tests\Feature;

use App\Models\Occasion;
use App\Models\WishlistCollection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdvancedPersonalTest extends TestCase
{
    use RefreshDatabase;

    public function test_collection_quantity_and_ownership(): void
    {
        $owner = $this->person();
        $other = $this->person();
        $this->actingAs($owner)->post(route('wishlist.collections.store'), ['name' => 'Birthday'])->assertSessionHasNoErrors();
        $list = WishlistCollection::where('user_id', $owner->id)->firstOrFail();
        $this->post(route('wishlist.store', $this->product()))->assertSessionHasNoErrors();
        $item = $owner->wishlistItems()->firstOrFail();
        $this->patch(route('wishlist.items.update', $item), ['quantity' => 3, 'wishlist_collection_id' => $list->id])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('wishlist_items', ['id' => $item->id, 'quantity' => 3, 'wishlist_collection_id' => $list->id]);
        $this->patchJson(route('wishlist.items.update', $item), ['quantity' => 100])->assertUnprocessable();
        $this->actingAs($other)->patchJson(route('wishlist.items.update', $item), ['quantity' => 2])->assertForbidden();
        $this->deleteJson(route('wishlist.collections.destroy', $list))->assertForbidden();
        $this->actingAs($owner)->delete(route('wishlist.collections.destroy', $list))->assertRedirect(route('wishlist.index'));
        $this->assertDatabaseHas('wishlist_items', ['id' => $item->id, 'wishlist_collection_id' => null, 'quantity' => 3]);
    }

    public function test_private_collection_link_is_denied_even_to_followers(): void
    {
        $this->withoutVite();
        $owner = $this->person();
        $follower = $this->person();
        $follower->following()->attach($owner->id);
        $this->actingAs($owner)->post(route('wishlist.collections.store'), ['name' => 'Private list']);
        $list = WishlistCollection::where('user_id', $owner->id)->firstOrFail();
        $this->patch(route('wishlist.collections.update', $list), ['name' => 'Private list', 'visibility' => 'private'])->assertSessionHasNoErrors();
        $url = route('profiles.show', ['user' => $owner, 'collection' => $list->id]);
        $this->get($url)->assertOk();
        $this->actingAs($follower)->get($url)->assertNotFound();
    }

    public function test_reservation_is_exclusive_and_only_reserver_can_cancel(): void
    {
        $owner = $this->person(['wishlist_visibility' => 'public']);
        $first = $this->person();
        $second = $this->person();
        $this->actingAs($owner)->post(route('wishlist.store', $this->product()));
        $item = $owner->wishlistItems()->firstOrFail();
        $this->postJson(route('wishlist.reserve', $item))->assertForbidden();
        $this->actingAs($first)->post(route('wishlist.reserve', $item))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('wishlist_items', ['id' => $item->id, 'reserved_by' => $first->id]);
        $this->actingAs($second)->postJson(route('wishlist.reserve', $item))->assertUnprocessable();
        $this->deleteJson(route('wishlist.unreserve', $item))->assertForbidden();
        $this->actingAs($first)->delete(route('wishlist.unreserve', $item))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('wishlist_items', ['id' => $item->id, 'reserved_by' => null]);
    }

    public function test_private_occasion_disables_follower_reminders_and_rejects_foreign_edits(): void
    {
        $owner = $this->person();
        $other = $this->person();
        $type = Occasion::create(['name' => 'QA Birthday', 'slug' => 'qa-birthday', 'is_personal' => true, 'is_active' => true]);
        $this->actingAs($owner)->post(route('user-occasions.store'), ['occasion_id' => $type->id, 'date' => '2000-05-20', 'visibility' => 'private', 'remind_followers' => true, 'reminder_days' => 7])->assertSessionHasNoErrors();
        $occasion = $owner->userOccasions()->firstOrFail();
        $this->assertDatabaseHas('user_occasions', ['id' => $occasion->id, 'visibility' => 'private', 'remind_followers' => false, 'reminder_days' => 7]);
        $this->patchJson(route('user-occasions.update', $occasion), ['reminder_days' => 2])->assertUnprocessable();
        $this->actingAs($other)->patchJson(route('user-occasions.update', $occasion), ['visibility' => 'public'])->assertForbidden();
    }

    public function test_personal_messages_are_isolated_and_marked_read(): void
    {
        $a = $this->person(); $b = $this->person(); $c = $this->person();
        $this->actingAs($a)->postJson(route('messages.store', $b), ['body' => 'QA private message'])->assertCreated();
        $this->postJson(route('messages.store', $b), ['body' => ''])->assertUnprocessable();
        $this->postJson(route('messages.store', $a), ['body' => 'self'])->assertNotFound();
        $this->actingAs($c)->getJson(route('messages.poll', $a))->assertOk()->assertExactJson([]);
        $this->assertDatabaseHas('personal_messages', ['sender_id' => $a->id, 'recipient_id' => $b->id, 'read_at' => null]);
        $this->actingAs($b)->getJson(route('messages.poll', $a))->assertOk()->assertJsonPath('0.body', 'QA private message')->assertJsonPath('0.mine', false);
        $this->assertNotNull(DB::table('personal_messages')->where('sender_id', $a->id)->value('read_at'));
    }

    public function test_store_messages_are_isolated_by_customer(): void
    {
        $store = $this->product()->store;
        $a = $this->person(); $b = $this->person();
        $this->actingAs($a)->postJson(route('store-messages.send', $store), ['body' => 'QA store message'])->assertCreated();
        $this->getJson(route('store-messages.poll', $store))->assertOk()->assertJsonPath('0.body', 'QA store message');
        $this->actingAs($b)->getJson(route('store-messages.poll', $store))->assertOk()->assertExactJson([]);
    }

    public function test_image_sections_save_independently_and_remove_files(): void
    {
        Storage::fake('public');
        $user = $this->person(['occasion_reminders' => true]);
        $this->actingAs($user)->patch(route('profile.update'), ['settings_section' => 'avatar', 'avatar' => UploadedFile::fake()->image('avatar.jpg')])->assertSessionHasNoErrors();
        $avatar = $user->fresh()->avatar_path;
        $this->assertNotNull($avatar);
        Storage::disk('public')->assertExists($avatar);
        $this->patch(route('profile.update'), ['settings_section' => 'cover', 'cover' => UploadedFile::fake()->image('cover.jpg')])->assertSessionHasNoErrors();
        $cover = $user->fresh()->cover_path;
        $this->assertNotNull($cover);
        Storage::disk('public')->assertExists($cover);
        $this->assertSame($avatar, $user->fresh()->avatar_path);
        $this->assertTrue((bool) $user->fresh()->occasion_reminders);
        $this->patch(route('profile.update'), ['settings_section' => 'cover', 'remove_cover' => true])->assertSessionHasNoErrors();
        $this->assertNull($user->fresh()->cover_path);
        Storage::disk('public')->assertMissing($cover);
        Storage::disk('public')->assertExists($avatar);
    }
}
