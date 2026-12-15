<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GiftingTest extends TestCase
{
    use RefreshDatabase;

    public function test_sending_a_gift_creates_a_pending_order_and_checkout(): void
    {
        $sender = $this->person();
        $recipient = $this->person();
        $product = $this->product(['price' => '20.000']);

        $this->actingAs($sender)->post(route('gifts.store', $product), ['recipient' => $recipient->username, 'gift_message' => 'Enjoy'])
            ->assertRedirect('https://checkout.stripe.test/cs_test_1');

        $payment = Payment::sole();
        $this->assertSame('pending', $payment->status);
        $this->assertSame('23.000', $payment->amount);
        $this->assertSame('pending_payment', $payment->order->status);
        $this->assertSame($recipient->address, $payment->order->delivery_address);
    }

    public function test_gift_needs_recipient_delivery_details(): void
    {
        $sender = $this->person();
        $recipient = User::factory()->create();

        $this->actingAs($sender)->post(route('gifts.store', $this->product()), ['recipient' => $recipient->username])
            ->assertSessionHasErrors('gift');
        $this->assertSame(0, Payment::count());
    }

    public function test_paid_webhook_is_idempotent_and_reduces_stock_once(): void
    {
        $product = $this->product(['stock' => 2]);
        $this->actingAs($this->person())->post(route('gifts.store', $product), ['recipient' => $this->person()->username]);
        $payment = Payment::sole();

        $payments = app(PaymentService::class);
        $payments->markPaid($payment, 'pi_1');
        $payments->markPaid($payment->fresh(), 'pi_1');

        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertSame('paid', Order::sole()->status);
        $this->assertSame(1, $product->fresh()->stock);
        $this->assertSame([], $this->stripe->refunds);
    }

    public function test_payment_for_sold_out_gift_is_refunded(): void
    {
        $product = $this->product(['stock' => 1]);
        $this->actingAs($this->person())->post(route('gifts.store', $product), ['recipient' => $this->person()->username]);
        $payment = Payment::sole();
        $product->forceFill(['stock' => 0])->save();

        app(PaymentService::class)->markPaid($payment, 'pi_1');

        $this->assertSame('refunded', Order::sole()->status);
        $this->assertSame('refunded', $payment->fresh()->status);
        $this->assertSame([$payment->id], $this->stripe->refunds);
    }

    public function test_vendor_cannot_skip_order_stages_or_touch_other_stores(): void
    {
        $product = $this->product();
        $this->actingAs($this->person())->post(route('gifts.store', $product), ['recipient' => $this->person()->username]);
        app(PaymentService::class)->markPaid(Payment::sole(), 'pi_1');
        $order = Order::sole();
        $vendor = $product->store->owner;

        $this->actingAs($vendor)->patch(route('vendor.orders.update', $order), ['status' => 'ready'])->assertSessionHas('error');
        $this->actingAs($vendor)->patch(route('vendor.orders.update', $order), ['status' => 'delivered'])->assertSessionHasErrors('status');
        $this->actingAs($vendor)->patch(route('vendor.orders.update', $order), ['status' => 'preparing']);
        $this->assertSame('preparing', $order->fresh()->status);

        $other = $this->product()->store->owner;
        $this->actingAs($other)->patch(route('vendor.orders.update', $order), ['status' => 'ready'])->assertForbidden();
    }
}
