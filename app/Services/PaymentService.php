<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

// Owns the payment state machine: pending -> paid | expired, paid -> refunded.
class PaymentService
{
    public function __construct(
        private StripeGateway $stripe,
        private GiftService $gifts,
        private GroupGiftService $groupGifts,
        private StoreService $stores,
    ) {}

    // Called from the webhook, the success page and reconciliation; safe to run many times.
    public function markPaid(Payment $payment, ?string $paymentIntentId): void
    {
        $refundAfter = DB::transaction(function () use ($payment, $paymentIntentId) {
            $updated = Payment::whereKey($payment->id)->where('status', 'pending')->update([
                'status' => 'paid',
                'paid_at' => now(),
                'stripe_payment_intent_id' => $paymentIntentId,
            ]);

            if ($updated === 0) {
                return false;
            }

            $payment->refresh();

            return match ($payment->type) {
                'gift' => $this->gifts->confirmPaid($payment),
                'contribution' => $this->groupGifts->confirmContribution($payment),
                'subscription' => $this->stores->extendSubscription($payment),
            };
        });

        if ($refundAfter) {
            $this->refund($payment->fresh());
        }
    }

    public function markExpired(Payment $payment): void
    {
        $updated = Payment::whereKey($payment->id)->where('status', 'pending')->update(['status' => 'expired']);

        if ($updated && $payment->type === 'gift') {
            $payment->order()->where('status', 'pending_payment')->update(['status' => 'cancelled', 'cancelled_at' => now()]);
        }
    }

    // The decision to refund is already saved; here we only talk to Stripe, then record the result.
    public function refund(Payment $payment): bool
    {
        if ($payment->status !== 'paid' || $payment->stripe_payment_intent_id === null) {
            return false;
        }

        try {
            retry(3, fn () => $this->stripe->refund($payment), 500);
        } catch (Throwable $e) {
            Log::warning('Refund failed, reconciliation will retry.', ['payment' => $payment->id, 'error' => $e->getMessage()]);

            return false;
        }

        DB::transaction(function () use ($payment) {
            $updated = Payment::whereKey($payment->id)->where('status', 'paid')
                ->update(['status' => 'refunded', 'refunded_at' => now()]);

            if ($updated && $payment->type === 'gift') {
                $payment->order()->whereIn('status', ['paid', 'preparing', 'ready', 'cancelled'])
                    ->update(['status' => 'refunded']);
            }
        });

        $payment->user->notify(new \App\Notifications\PaymentRefunded($payment->fresh()));

        return true;
    }

    // Asks Stripe before deciding, so a payment that really went through is never expired.
    public function syncFromStripe(Payment $payment): void
    {
        $session = $this->stripe->retrieveSession($payment->stripe_session_id);

        if ($session['payment_status'] === 'paid') {
            $this->markPaid($payment, $session['payment_intent']);
        } elseif ($session['status'] === 'expired') {
            $this->markExpired($payment);
        }
    }

    // A paid payment whose order or group gift was cancelled is still owed a refund.
    public function owedRefunds()
    {
        return Payment::where('status', 'paid')->where(function ($q) {
            $q->whereHas('order', fn ($o) => $o->whereIn('status', ['cancelled', 'refunded']))
                ->orWhereHas('groupGift', fn ($g) => $g->where('status', 'cancelled'));
        })->get();
    }
}
