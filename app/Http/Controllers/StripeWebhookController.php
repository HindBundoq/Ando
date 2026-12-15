<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\PaymentService;
use App\Services\StripeGateway;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Throwable;

// Signature-verified; every handler is safe to run more than once.
class StripeWebhookController extends Controller
{
    public function __invoke(Request $request, StripeGateway $stripe, PaymentService $payments): Response
    {
        try {
            $event = $stripe->constructEvent($request->getContent(), (string) $request->header('Stripe-Signature'));
        } catch (Throwable) {
            return response('Invalid signature', 400);
        }

        $session = $event->data->object;
        $payment = Payment::where('stripe_session_id', $session->id ?? null)->first();

        if ($payment) {
            match ($event->type) {
                'checkout.session.completed', 'checkout.session.async_payment_succeeded' => $session->payment_status === 'paid'
                    ? $payments->markPaid($payment, is_string($session->payment_intent) ? $session->payment_intent : null)
                    : null,
                'checkout.session.expired' => $payments->markExpired($payment),
                default => null,
            };
        }

        return response('ok');
    }
}
