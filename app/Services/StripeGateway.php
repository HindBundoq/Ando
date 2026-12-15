<?php

namespace App\Services;

use App\Models\Payment;
use App\Support\Money;
use Stripe\StripeClient;

// All Stripe calls live here so they can be faked in tests.
class StripeGateway
{
    private ?StripeClient $client = null;

    /**
     * @return array{id: string, url: string, expires_at: int}
     */
    public function createCheckoutSession(Payment $payment, string $title, string $successUrl, string $cancelUrl): array
    {
        $session = $this->client()->checkout->sessions->create([
            'mode' => 'payment',
            'customer_email' => $payment->user->email,
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => config('services.stripe.currency'),
                    'unit_amount' => Money::toFils($payment->amount),
                    'product_data' => ['name' => $title],
                ],
            ]],
            'metadata' => ['payment_id' => (string) $payment->id],
            'success_url' => $successUrl.'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $cancelUrl,
            'expires_at' => now()->addMinutes(config('wishly.payment_hold_minutes'))->timestamp,
        ], ['idempotency_key' => 'checkout-payment-'.$payment->id]);

        return ['id' => $session->id, 'url' => $session->url, 'expires_at' => $session->expires_at];
    }

    /**
     * @return array{status: string, payment_status: string, payment_intent: ?string}
     */
    public function retrieveSession(string $sessionId): array
    {
        $session = $this->client()->checkout->sessions->retrieve($sessionId);

        return [
            'status' => $session->status,
            'payment_status' => $session->payment_status,
            'payment_intent' => is_string($session->payment_intent) ? $session->payment_intent : $session->payment_intent?->id,
        ];
    }

    public function expireSession(string $sessionId): void
    {
        $this->client()->checkout->sessions->expire($sessionId);
    }

    // Same key on every retry, so Stripe refunds a payment at most once.
    public function refund(Payment $payment): void
    {
        $this->client()->refunds->create(
            ['payment_intent' => $payment->stripe_payment_intent_id],
            ['idempotency_key' => 'refund-payment-'.$payment->id],
        );
    }

    public function constructEvent(string $payload, string $signature): \Stripe\Event
    {
        return \Stripe\Webhook::constructEvent($payload, $signature, config('services.stripe.webhook_secret'));
    }

    private function client(): StripeClient
    {
        return $this->client ??= new StripeClient(config('services.stripe.secret'));
    }
}
