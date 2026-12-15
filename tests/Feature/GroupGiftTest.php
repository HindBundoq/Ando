<?php

namespace Tests\Feature;

use App\Models\GroupGift;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupGiftTest extends TestCase
{
    use RefreshDatabase;

    private function openGroupGift(): GroupGift
    {
        $recipient = $this->person();
        $product = $this->product(['price' => '20.000']);
        $this->actingAs($recipient)->post(route('wishlist.store', $product));
        $this->actingAs($this->person())->post(route('group-gifts.store', $recipient->wishlistItems()->first()));

        return GroupGift::sole();
    }

    public function test_contributions_complete_the_gift_and_create_one_order(): void
    {
        $groupGift = $this->openGroupGift();
        $payments = app(PaymentService::class);

        $this->actingAs($this->person())->post(route('group-gifts.contribute', $groupGift), ['amount' => '10.000']);
        $this->actingAs($this->person())->post(route('group-gifts.contribute', $groupGift), ['amount' => '13.000']);

        foreach (Payment::all() as $payment) {
            $payments->markPaid($payment, 'pi_'.$payment->id);
        }

        $this->assertSame('completed', $groupGift->fresh()->status);
        $this->assertSame(1, Order::count());
        $this->assertSame('paid', Order::sole()->status);
        $this->assertNotNull($groupGift->wishlistItem->fresh()->gifted_at);
    }

    public function test_contribution_rules_are_validated(): void
    {
        $groupGift = $this->openGroupGift();
        $friend = $this->person();

        $this->actingAs($friend)->post(route('group-gifts.contribute', $groupGift), ['amount' => '0.500'])->assertSessionHasErrors('amount');
        $this->actingAs($friend)->post(route('group-gifts.contribute', $groupGift), ['amount' => '50.000'])->assertSessionHasErrors('amount');
        $this->actingAs($friend)->post(route('group-gifts.contribute', $groupGift), ['amount' => '22.500'])->assertSessionHasErrors('amount');
        $this->actingAs($friend)->post(route('group-gifts.contribute', $groupGift), ['amount' => '5.005'])->assertSessionHasErrors('amount');
        $this->assertSame(0, Payment::count());
    }

    public function test_recipient_cannot_contribute_to_own_gift(): void
    {
        $groupGift = $this->openGroupGift();

        $this->actingAs($groupGift->wishlistItem->user)->post(route('group-gifts.contribute', $groupGift), ['amount' => '5.000'])
            ->assertSessionHasErrors();
        $this->assertSame(0, Payment::count());
    }

    public function test_expired_group_gift_refunds_everyone(): void
    {
        $groupGift = $this->openGroupGift();
        $this->actingAs($this->person())->post(route('group-gifts.contribute', $groupGift), ['amount' => '5.000']);
        app(PaymentService::class)->markPaid(Payment::sole(), 'pi_1');

        $this->travel(config('wishly.group_gift.deadline_days') + 1)->days();
        $this->artisan('group-gifts:process')->assertSuccessful();

        $this->assertSame('cancelled', $groupGift->fresh()->status);
        $this->assertSame('expired', $groupGift->fresh()->cancel_reason);
        $this->assertSame('refunded', Payment::sole()->status);
    }
}
