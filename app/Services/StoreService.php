<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Store;
use App\Notifications\StoreStatusChanged;
use App\Notifications\SubscriptionRenewed;
use Illuminate\Support\Facades\DB;

class StoreService
{
    public function __construct(private GiftService $gifts) {}

    public function approve(Store $store): void
    {
        $store->status = 'approved';
        $store->rejection_reason = null;

        // The free trial starts only on the first approval.
        if ($store->approved_at === null) {
            $store->approved_at = now();
            $store->subscription_ends_at = now()->addDays(config('wishly.subscription.trial_days'));
        }

        $store->save();
        $store->owner->notify(new StoreStatusChanged($store));
    }

    public function reject(Store $store, string $reason): void
    {
        $store->forceFill(['status' => 'rejected', 'rejection_reason' => $reason])->save();
        $store->owner->notify(new StoreStatusChanged($store));
    }

    public function suspend(Store $store): void
    {
        $store->forceFill(['status' => 'suspended'])->save();
        $store->owner->notify(new StoreStatusChanged($store));
    }

    public function resubmit(Store $store): void
    {
        $store->forceFill(['status' => 'pending', 'rejection_reason' => null])->save();
    }

    public function startRenewal(Store $store): Payment
    {
        $payment = Payment::create([
            'user_id' => $store->owner_id,
            'type' => 'subscription',
            'store_id' => $store->id,
            'amount' => config('wishly.subscription.price'),
            'stripe_session_id' => 'pending-subscription-'.uniqid(),
            'expires_at' => now()->addMinutes(config('wishly.payment_hold_minutes')),
        ]);

        return $this->gifts->attachSession($payment, 'Wishly monthly subscription · '.$store->name,
            route('vendor.subscription.success', $payment), route('vendor.subscription'));
    }

    // Runs inside PaymentService::markPaid's transaction.
    public function extendSubscription(Payment $payment): bool
    {
        $store = Store::whereKey($payment->store_id)->lockForUpdate()->first();
        $from = $store->subscription_ends_at?->isFuture() ? $store->subscription_ends_at : now();
        $store->forceFill(['subscription_ends_at' => $from->copy()->addMonthNoOverflow()])->save();

        DB::afterCommit(fn () => $store->owner->notify(new SubscriptionRenewed($store)));

        return false;
    }
}
