<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Models\WishlistItem;
use App\Notifications\GiftReceived;
use App\Notifications\GiftSent;
use App\Notifications\OrderStatusChanged;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Individual gifts: one product, one recipient, one order.
class GiftService
{
    public function __construct(private StripeGateway $stripe) {}

    public function startCheckout(User $sender, User $recipient, Product $product, ?WishlistItem $item, ?string $message): Payment
    {
        $this->assertCanGift($sender, $recipient, $product, $item);

        $payment = DB::transaction(function () use ($sender, $recipient, $product, $item, $message) {
            if ($item) {
                $item = WishlistItem::whereKey($item->id)->lockForUpdate()->firstOrFail();
                $this->assertCanGift($sender, $recipient, $product, $item);
            }
            $order = new Order([
                'recipient_id' => $recipient->id,
                'product_id' => $product->id,
                'wishlist_item_id' => $item?->id,
                'product_price' => $product->price,
                'delivery_fee' => config('wishly.delivery_fee'),
                'gift_message' => $message,
                'delivery_phone' => $recipient->phone,
                'delivery_governorate' => $recipient->governorate,
                'delivery_address' => $recipient->address,
            ]);
            $order->sender_id = $sender->id;
            $order->save();

            return Payment::create([
                'user_id' => $sender->id,
                'type' => 'gift',
                'order_id' => $order->id,
                'amount' => Money::fromFils($order->totalFils()),
                'stripe_session_id' => 'pending-'.$order->id,
                'expires_at' => now()->addMinutes(config('wishly.payment_hold_minutes')),
            ]);
        });

        return $this->attachSession($payment, "Gift: {$product->name} for {$recipient->first_name}",
            route('gifts.success', $payment), route('products.show', $product));
    }

    // Runs inside PaymentService::markPaid's transaction. Returns true when the payment must be refunded.
    public function confirmPaid(Payment $payment): bool
    {
        $order = Order::whereKey($payment->order_id)->lockForUpdate()->first();
        $product = Product::whereKey($order->product_id)->lockForUpdate()->first();
        $item = $order->wishlist_item_id ? WishlistItem::withTrashed()->whereKey($order->wishlist_item_id)->lockForUpdate()->first() : null;

        $itemTaken = $item && ($item->gifted_at !== null || $item->trashed() || $item->reservedForOther((int) $order->sender_id) || $item->activeGroupGift()->exists());

        if ($product->stock < 1 || $product->status !== 'active' || $itemTaken) {
            $order->forceFill(['status' => 'cancelled', 'cancelled_at' => now()])->save();

            return true;
        }

        $product->decrement('stock');
        $item?->forceFill(['gifted_at' => now(), 'reserved_by' => null, 'reserved_until' => null])->save();
        $order->forceFill(['status' => 'paid', 'paid_at' => now()])->save();

        DB::afterCommit(function () use ($order) {
            $order->sender->notify(new GiftSent($order));
            $order->recipient->notify(new GiftReceived($order));
        });

        return false;
    }

    public function updateStatus(Order $order, string $status): void
    {
        $order->status = $status;
        if ($status === 'delivered') {
            $order->delivered_at = now();
        }
        $order->save();

        $order->recipient->notify(new OrderStatusChanged($order));
        $order->sender?->notify(new OrderStatusChanged($order));
    }

    // Admin cancellation: only before the order leaves for delivery.
    public function cancel(Order $order, PaymentService $payments): void
    {
        if (! $order->isCancellable()) {
            throw ValidationException::withMessages(['order' => __('This order is already out for delivery and cannot be cancelled.')]);
        }

        DB::transaction(function () use ($order) {
            $order->forceFill(['status' => 'cancelled', 'cancelled_at' => now()])->save();
            $order->product()->increment('stock');
            $order->wishlistItem?->forceFill(['gifted_at' => null])->save();
        });

        $payment = $order->group_gift_id ? null : $order->payments()->where('status', 'paid')->first();
        if ($payment) {
            $payments->refund($payment);
        }

        if ($order->group_gift_id) {
            foreach ($order->groupGift->contributions()->where('status', 'paid')->get() as $contribution) {
                $payments->refund($contribution);
            }
        }
    }

    public function attachSession(Payment $payment, string $title, string $successUrl, string $cancelUrl): Payment
    {
        $session = $this->stripe->createCheckoutSession($payment, $title, $successUrl, $cancelUrl);

        $payment->update([
            'stripe_session_id' => $session['id'],
            'expires_at' => now()->setTimestamp($session['expires_at']),
        ]);
        $payment->checkout_url = $session['url'];

        return $payment;
    }

    private function assertCanGift(User $sender, User $recipient, Product $product, ?WishlistItem $item): void
    {
        $errors = match (true) {
            $sender->id === $recipient->id => __('You cannot send a gift to yourself.'),
            ! $recipient->canReceiveGifts() => __(":name hasn't set up gift delivery yet.", ['name' => $recipient->first_name]),
            ! $product->isAvailable() => __('This gift is not available right now.'),
            $item && $item->user_id !== $recipient->id => __('This wishlist item belongs to someone else.'),
            $item && ($item->product_id !== $product->id || ! app(WishlistService::class)->canViewItem($item, $sender)) => __('This gift cannot be reserved right now.'),
            $item && $item->reservedForOther($sender->id) => __('Reserved by a friend'),
            $item && $item->isGifted() => __('This wish has already been gifted.'),
            $item && $item->activeGroupGift()->exists() => __('Friends are already gifting this together. Join the group gift instead.'),
            default => null,
        };

        if ($errors) {
            throw ValidationException::withMessages(['gift' => $errors]);
        }
    }
}
