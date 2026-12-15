<?php

namespace Tests\Fakes;

use App\Models\Payment;
use App\Services\StripeGateway;

// Records calls instead of talking to Stripe.
class FakeStripeGateway extends StripeGateway
{
    public array $sessions = [];

    public array $refunds = [];

    public function createCheckoutSession(Payment $payment, string $title, string $successUrl, string $cancelUrl): array
    {
        $id = 'cs_test_'.$payment->id;
        $this->sessions[$id] = $payment->id;

        return ['id' => $id, 'url' => 'https://checkout.stripe.test/'.$id, 'expires_at' => now()->addMinutes(30)->timestamp];
    }

    public function retrieveSession(string $sessionId): array
    {
        return ['status' => 'open', 'payment_status' => 'unpaid', 'payment_intent' => null];
    }

    public function expireSession(string $sessionId): void {}

    public function refund(Payment $payment): void
    {
        $this->refunds[] = $payment->id;
    }
}
