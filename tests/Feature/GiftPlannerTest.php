<?php

namespace Tests\Feature;

use App\Models\GiftPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GiftPlannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_private_plan(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user)->post(route('gift-planner.store'), [
            'recipient' => 'Friend', 'gift_date' => now()->addDay()->toDateString(), 'budget' => 25,
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('gift_plans', ['user_id' => $user->id, 'recipient' => 'Friend', 'status' => 'planned']);
    }

    public function test_other_user_cannot_modify_plan(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);
        $plan = new GiftPlan(['recipient' => 'Friend', 'gift_date' => now()->addDay(), 'budget' => 25]);
        $plan->user_id = $owner->id;
        $plan->save();
        $this->actingAs($other)->patch(route('gift-planner.update', $plan), ['status' => 'purchased', 'cost' => 10])->assertForbidden();
        $this->delete(route('gift-planner.destroy', $plan))->assertForbidden();
        $this->assertDatabaseHas('gift_plans', ['id' => $plan->id, 'status' => 'planned']);
    }
    public function test_plan_rejects_unavailable_product_and_negative_budget(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $product = $this->product(['stock' => 0]);
        $data = ['recipient' => 'Friend', 'gift_date' => now()->addDay()->toDateString(), 'budget' => 25];
        $this->actingAs($user)->post(route('gift-planner.store'), $data + ['product_id' => $product->id])
            ->assertSessionHasErrors('product_id');
        $this->post(route('gift-planner.store'), array_replace($data, ['budget' => -1]))
            ->assertSessionHasErrors('budget');
        $this->assertDatabaseCount('gift_plans', 0);
    }

    public function test_plan_uses_catalog_price_and_rejects_invalid_updates(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $product = $this->product(['price' => '12.500']);
        $this->actingAs($user)->post(route('gift-planner.store'), [
            'recipient' => 'Friend', 'gift_date' => now()->addDay()->toDateString(),
            'budget' => 25, 'product_id' => $product->id, 'cost' => 0,
        ])->assertSessionHasNoErrors();
        $plan = GiftPlan::where('user_id', $user->id)->sole();
        $this->assertEquals(12.5, $plan->cost);
        $this->patch(route('gift-planner.update', $plan), ['status' => 'invalid', 'cost' => -1])
            ->assertSessionHasErrors(['status', 'cost']);
        $this->assertSame('planned', $plan->fresh()->status);
        $this->assertEquals(12.5, $plan->fresh()->cost);
    }
}
