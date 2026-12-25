<?php

namespace App\Services;

use App\Models\GroupGift;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Models\WishlistItem;
use App\Notifications\GroupGiftCancelled;
use App\Notifications\GroupGiftCompleted;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GroupGiftService
{
    public function __construct(private GiftService $gifts) {}

    public function start(User $creator, WishlistItem $item): GroupGift
    {
        $recipient = $item->user;

        $error = match (true) {
            $creator->id === $recipient->id => __('Friends start group gifts for you.'),
            $item->isGifted() => __('This wish has already been gifted.'),
            ! $recipient->canReceiveGifts() => __(":name hasn't set up gift delivery yet.", ['name' => $recipient->first_name]),
            ! $item->product->isAvailable() => __('This gift is not available right now.'),
            default => null,
        };
        if ($error) {
            throw ValidationException::withMessages(['group_gift' => $error]);
        }

        return DB::transaction(function () use ($creator, $item) {
            $item = WishlistItem::whereKey($item->id)->lockForUpdate()->firstOrFail();
            if ($item->isGifted() || $item->hasReservation()) {
                throw ValidationException::withMessages(['group_gift' => __('This gift cannot be reserved right now.')]);
            }

            if ($existing = $item->activeGroupGift()->first()) {
                return $existing;
            }

            $groupGift = new GroupGift([
                'wishlist_item_id' => $item->id,
                'product_price' => $item->product->price,
                'delivery_fee' => config('wishly.delivery_fee'),
                'deadline_at' => now()->addDays(config('wishly.group_gift.deadline_days')),
            ]);
            $groupGift->creator_id = $creator->id;
            $groupGift->save();

            return $groupGift;
        });
    }

    // Holds the amount for 30 minutes while the contributor is on Stripe.
    public function startContribution(User $user, GroupGift $groupGift, string $amount): Payment
    {
        $payment = DB::transaction(function () use ($user, $groupGift, $amount) {
            $groupGift = GroupGift::whereKey($groupGift->id)->lockForUpdate()->first();

            $this->assertValidContribution($user, $groupGift, Money::toFils($amount));

            return Payment::create([
                'user_id' => $user->id,
                'type' => 'contribution',
                'group_gift_id' => $groupGift->id,
                'amount' => Money::fromFils(Money::toFils($amount)),
                'stripe_session_id' => 'pending-contribution-'.uniqid(),
                'expires_at' => now()->addMinutes(config('wishly.payment_hold_minutes')),
            ]);
        });

        $item = $groupGift->wishlistItem;

        return $this->gifts->attachSession($payment,
            "Gift Together: {$item->product->name} for {$item->user->first_name}",
            route('group-gifts.success', $payment), route('group-gifts.show', $groupGift));
    }

    public function assertValidContribution(User $user, GroupGift $groupGift, int $fils): void
    {
        $min = Money::toFils(config('wishly.group_gift.min_contribution'));
        $remaining = $groupGift->remainingFils();
        $recipientId = $groupGift->wishlistItem->user_id;

        $error = match (true) {
            $user->id === $recipientId => __('You cannot contribute to your own gift.'),
            ! $groupGift->isFunding() || $groupGift->deadline_at->isPast() => __('This group gift is no longer collecting.'),
            ! $groupGift->wishlistItem->product->isAvailable() => __('This gift is unavailable for now, so contributions are paused.'),
            $remaining === 0 => __('The full amount is already collected or being paid right now.'),
            $fils <= 0 || ! Money::isValidStep(Money::fromFils($fils)) => __('Enter an amount in steps of 0.010 JOD.'),
            $fils > $remaining => __('That is more than the remaining :amount.', ['amount' => Money::format(Money::fromFils($remaining))]),
            $fils < $remaining && $fils < $min => __('The minimum contribution is :amount.', ['amount' => Money::format(config('wishly.group_gift.min_contribution'))]),
            $fils < $remaining && $remaining - $fils < $min => __('Pay the full remaining amount, or leave at least :amount for others.', ['amount' => Money::format(config('wishly.group_gift.min_contribution'))]),
            default => null,
        };

        if ($error) {
            throw ValidationException::withMessages(['amount' => $error]);
        }
    }

    // Runs inside PaymentService::markPaid's transaction. Returns true when the contribution must be refunded.
    public function confirmContribution(Payment $payment): bool
    {
        $groupGift = GroupGift::whereKey($payment->group_gift_id)->lockForUpdate()->first();

        if (! $groupGift->isFunding()) {
            return true;
        }

        if ($groupGift->collectedFils() >= $groupGift->targetFils()) {
            $this->complete($groupGift);
        }

        return false;
    }

    private function complete(GroupGift $groupGift): void
    {
        $item = WishlistItem::withTrashed()->whereKey($groupGift->wishlist_item_id)->lockForUpdate()->first();
        $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
        $recipient = $item->user;

        if ($product->stock < 1 || $product->status !== 'active' || $item->isGifted()) {
            $this->markCancelled($groupGift, 'out_of_stock');

            return;
        }

        $product->decrement('stock');
        $item->forceFill(['gifted_at' => now()])->save();

        $order = new Order([
            'recipient_id' => $recipient->id,
            'product_id' => $product->id,
            'wishlist_item_id' => $item->id,
            'product_price' => $groupGift->product_price,
            'delivery_fee' => $groupGift->delivery_fee,
            'delivery_phone' => $recipient->phone,
            'delivery_governorate' => $recipient->governorate,
            'delivery_address' => $recipient->address,
        ]);
        $order->group_gift_id = $groupGift->id;
        $order->forceFill(['status' => 'paid', 'paid_at' => now()])->save();

        $groupGift->forceFill(['status' => 'completed', 'completed_at' => now()])->save();

        DB::afterCommit(function () use ($groupGift) {
            foreach ($this->participants($groupGift) as $user) {
                $user->notify(new GroupGiftCompleted($groupGift));
            }
        });
    }

    // Cancelling only records the decision; refunds follow outside the transaction.
    public function cancel(GroupGift $groupGift, string $reason, PaymentService $payments): void
    {
        if (! $groupGift->isFunding()) {
            throw ValidationException::withMessages(['group_gift' => __('Only a group gift that is still collecting can be cancelled.')]);
        }

        if ($reason === 'creator' && $groupGift->contributions()->whereIn('status', ['paid', 'pending'])->exists()) {
            throw ValidationException::withMessages(['group_gift' => __('Someone has already contributed, so only an admin can cancel this now.')]);
        }

        DB::transaction(fn () => $this->markCancelled(GroupGift::whereKey($groupGift->id)->lockForUpdate()->first(), $reason));

        $this->refundAll($groupGift->fresh(), $payments);
    }

    public function refundAll(GroupGift $groupGift, PaymentService $payments): void
    {
        foreach ($groupGift->contributions()->where('status', 'paid')->get() as $payment) {
            $payments->refund($payment);
        }
    }

    private function markCancelled(GroupGift $groupGift, string $reason): void
    {
        $groupGift->forceFill(['status' => 'cancelled', 'cancel_reason' => $reason, 'cancelled_at' => now()])->save();

        DB::afterCommit(function () use ($groupGift) {
            foreach ($this->participants($groupGift) as $user) {
                $user->notify(new GroupGiftCancelled($groupGift));
            }
        });
    }

    /**
     * @return \Illuminate\Support\Collection<int, User>
     */
    public function participants(GroupGift $groupGift)
    {
        $ids = $groupGift->contributions()->whereIn('status', ['paid', 'refunded'])->pluck('user_id')
            ->push($groupGift->creator_id)->unique();

        return User::whereIn('id', $ids)->get();
    }
}
