<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\PaymentService;
use App\Services\StoreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class SubscriptionController extends Controller
{
    public function show(Request $request): View
    {
        $store = $request->user()->store;

        return view('pages.vendor.subscription', [
            'store' => $store,
            'price' => config('wishly.subscription.price'),
            'history' => $store->payments()->where('type', 'subscription')->where('status', '!=', 'pending')->latest()->get(),
        ]);
    }

    public function renew(Request $request, StoreService $stores): RedirectResponse
    {
        $store = $request->user()->store;

        if (! $store->isApproved()) {
            return back()->with('error', 'Your store must be approved before you can subscribe.');
        }

        try {
            $payment = $stores->startRenewal($store);
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Payment could not start. Check the Stripe test keys and try again.');
        }

        return redirect()->away($payment->checkout_url);
    }

    public function success(Request $request, Payment $payment, PaymentService $payments): RedirectResponse
    {
        abort_unless($payment->user_id === $request->user()->id && $payment->type === 'subscription', 403);

        if ($payment->status === 'pending') {
            rescue(fn () => $payments->syncFromStripe($payment), report: false);
        }

        return redirect()->route('vendor.subscription')->with(
            $payment->fresh()->status === 'paid' ? 'success' : 'error',
            $payment->fresh()->status === 'paid' ? 'Thank you! Your subscription is renewed.' : 'We are still confirming your payment. Refresh in a moment.'
        );
    }
}
