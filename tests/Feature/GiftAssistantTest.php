<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\AI\GeminiFallbackService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Mockery\MockInterface;
use Tests\TestCase;

class GiftAssistantTest extends TestCase
{
    use RefreshDatabase;

    public function test_recommendations_are_limited_to_available_catalog_products_within_budget(): void
    {
        $this->withoutVite();
        $user = $this->person();
        $match = $this->product(['name' => 'Catalog match', 'price' => '12.000']);
        $expensive = $this->product(['name' => 'Over budget', 'price' => '50.000']);
        $soldOut = $this->product(['name' => 'Sold out gift', 'stock' => 0]);
        $foreign = $this->person();
        $foreign->aiMessages()->create(['role' => 'user', 'content' => 'OTHER_PRIVATE_CHAT']);

        $this->mock(GeminiFallbackService::class, function (MockInterface $mock) use ($user, $match, $expensive, $soldOut) {
            $mock->shouldReceive('isConfigured')->andReturn(true);
            $mock->shouldReceive('reply')->once()->withArgs(function ($system, $history, $tokens) use ($user, $match) {
                return str_contains($system, $match->name)
                    && ! str_contains($system, 'Over budget')
                    && ! str_contains($system, 'Sold out gift')
                    && ! str_contains($system, $user->email)
                    && ! str_contains(json_encode($history), 'OTHER_PRIVATE_CHAT');
            })->andReturn(json_encode([
                'message' => 'A thoughtful suggestion.',
                'product_ids' => [$match->id, $match->id, $expensive->id, $soldOut->id, 999999, (string) $match->id],
            ]));
        });

        $this->actingAs($user)->post(route('chat.store'), ['message' => 'A gift for my sister', 'budget' => '20'])
            ->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame([$match->id], $user->aiMessages()->latest('id')->first()->product_ids);
        $this->get(route('chat.index'))->assertOk()
            ->assertSee('A thoughtful suggestion.')
            ->assertSee(route('products.show', $match))
            ->assertDontSee('OTHER_PRIVATE_CHAT')
            ->assertDontSee('Over budget')
            ->assertDontSee('Sold out gift');

        $match->update(['stock' => 0]);
        $this->get(route('chat.index'))->assertOk()
            ->assertDontSee(route('products.show', $match))
            ->assertViewHas('products', fn ($products) => $products->isEmpty());
    }

    public function test_personal_context_requires_explicit_consent_and_is_scoped_to_owner(): void
    {
        $user = $this->person();
        $other = $this->person();
        foreach ([[$user, 'OWN_PRIVATE_EVENT'], [$other, 'OTHER_PRIVATE_EVENT']] as [$owner, $name]) {
            $occasion = \App\Models\Occasion::create([
                'name' => $name, 'slug' => strtolower($name), 'is_personal' => true,
                'is_recurring' => false, 'is_active' => true,
            ]);
            $owner->userOccasions()->create(['occasion_id' => $occasion->id, 'date' => now()->addDays(5)->toDateString(), 'visibility' => 'private']);
        }
        $this->mock(GeminiFallbackService::class, function (MockInterface $mock) {
            $mock->shouldReceive('isConfigured')->andReturn(true);
            $mock->shouldReceive('reply')->once()->withArgs(fn ($system) => ! str_contains($system, 'OWN_PRIVATE_EVENT') && ! str_contains($system, 'OTHER_PRIVATE_EVENT'))
                ->andReturn('{"message":"General advice","product_ids":[]}');
            $mock->shouldReceive('reply')->once()->withArgs(fn ($system) => str_contains($system, 'OWN_PRIVATE_EVENT') && ! str_contains($system, 'OTHER_PRIVATE_EVENT'))
                ->andReturn('{"message":"Personal advice","product_ids":[]}');
        });
        $this->actingAs($user)->post(route('chat.store'), ['message' => 'Plan gifts'])->assertSessionHasNoErrors();
        $this->post(route('chat.store'), ['message' => 'Plan gifts', 'personalize' => '1'])->assertSessionHasNoErrors();
        $this->post(route('chat.store'), ['message' => 'Plan gifts', 'personalize' => 'invalid'])->assertSessionHasErrors('personalize');
    }

    public function test_unconfigured_assistant_rejects_direct_posts_without_storing_messages(): void
    {
        $user = $this->person();

        $this->actingAs($user)->from(route('chat.index'))
            ->post(route('chat.store'), ['message' => 'Gift ideas'])
            ->assertRedirect(route('chat.index'))->assertSessionHasErrors('message');

        $this->assertSame(0, $user->aiMessages()->count());
    }

    public function test_invalid_provider_response_does_not_store_a_fake_conversation(): void
    {
        $user = $this->person();
        $this->mock(GeminiFallbackService::class, function (MockInterface $mock) {
            $mock->shouldReceive('isConfigured')->andReturn(true);
            $mock->shouldReceive('reply')->once()->andReturn('not JSON');
        });

        $this->actingAs($user)->from(route('chat.index'))
            ->post(route('chat.store'), ['message' => 'Gift ideas'])
            ->assertSessionHasErrors('message');

        $this->assertSame(0, $user->aiMessages()->count());
    }

    public function test_assistant_is_personal_and_clear_only_removes_own_history(): void
    {
        $user = $this->person();
        $other = $this->person();
        foreach ([$user, $other] as $person) {
            $person->aiMessages()->create(['role' => 'user', 'content' => 'Gift ideas']);
        }

        $this->get(route('chat.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->vendor()->create())->get(route('chat.index'))->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->post(route('chat.store'), ['message' => 'Hello'])->assertForbidden();

        $this->actingAs($user)->delete(route('chat.destroy'))->assertRedirect(route('chat.index'));
        $this->assertSame(0, $user->aiMessages()->count());
        $this->assertSame(1, $other->aiMessages()->count());
    }

    public function test_invalid_image_never_reaches_provider(): void
    {
        $user = $this->person();
        $this->mock(GeminiFallbackService::class, function (MockInterface $mock) {
            $mock->shouldNotReceive('reply');
        });
        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('gift.png', '<?php echo 1;');
        $this->actingAs($user)->post(route('chat.store'), ['image' => $file])
            ->assertSessionHasErrors('image');
        $this->assertSame(0, $user->aiMessages()->count());
    }

    public function test_assistant_rate_limit_blocks_seventh_request(): void
    {
        $user = $this->person();
        $this->mock(GeminiFallbackService::class, function (MockInterface $mock) {
            $mock->shouldReceive('isConfigured')->andReturn(true);
            $mock->shouldReceive('reply')->times(6)->andReturn('{"message":"Gift ideas","product_ids":[]}');
        });
        $this->actingAs($user);
        for ($i = 0; $i < 6; $i++) {
            $this->post(route('chat.store'), ['message' => 'Gift ideas'])->assertSessionHasNoErrors();
        }
        $this->post(route('chat.store'), ['message' => 'Gift ideas'])->assertStatus(429);
        $this->assertSame(12, $user->aiMessages()->count());
    }

    public function test_oversized_provider_response_is_not_saved(): void
    {
        $user = $this->person();
        $this->mock(GeminiFallbackService::class, function (MockInterface $mock) {
            $mock->shouldReceive('isConfigured')->andReturn(true);
            $mock->shouldReceive('reply')->once()->andReturn(json_encode([
                'message' => str_repeat('x', 33000), 'product_ids' => [],
            ]));
        });
        $this->actingAs($user)->post(route('chat.store'), ['message' => 'Gift ideas'])
            ->assertSessionHasErrors('message');
        $this->assertSame(0, $user->aiMessages()->count());
    }

    public function test_budget_and_message_validation(): void
    {
        $this->actingAs($this->person())->post(route('chat.store'), ['message' => '', 'budget' => -1])
            ->assertSessionHasErrors(['message', 'budget']);
    }

    public function test_chat_layout_keeps_history_and_selected_thread_separate(): void
    {
        $this->withoutVite();
        $user = $this->person();
        $first = (string) Str::uuid();
        $second = (string) Str::uuid();
        foreach ([$first => 'First', $second => 'Second'] as $thread => $title) {
            $user->aiMessages()->create(['role' => 'user', 'content' => $title.' question', 'thread_key' => $thread]);
            $user->aiMessages()->create(['role' => 'assistant', 'content' => $title.' private answer', 'thread_key' => $thread]);
        }

        $this->actingAs($user)->get(route('chat.index', ['thread' => $second]))
            ->assertOk()
            ->assertSeeInOrder(['assistant-history', 'assistant-main', 'assistant-transcript', 'assistant-composer-wrap'], false)
            ->assertSee('First question')
            ->assertSee('Second private answer')
            ->assertDontSee('First private answer')
            ->assertDontSee('name="budget"', false)
            ->assertDontSee('data-magic-assistant', false);
    }

    public function test_personal_storefront_uses_the_animated_assistant_launcher(): void
    {
        $this->withoutVite();

        $this->actingAs($this->person())->get(route('home'))
            ->assertOk()
            ->assertSee('data-magic-assistant', false)
            ->assertSee('images/assistant/santa-flight.gif')
            ->assertSee('images/assistant/gift-mascot.gif');

        $this->actingAs(User::factory()->vendor()->create())->get(route('home'))
            ->assertOk()
            ->assertDontSee('data-magic-assistant', false);
    }
}
