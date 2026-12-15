<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Console\Command;
use Throwable;

class ReconcilePayments extends Command
{
    protected $signature = 'payments:reconcile';

    protected $description = 'Settle expired checkout holds with Stripe and retry refunds that are still owed';

    public function handle(PaymentService $payments): int
    {
        $stale = Payment::where('status', 'pending')->where('expires_at', '<', now())
            ->where('stripe_session_id', 'like', 'cs_%')->get();

        foreach ($stale as $payment) {
            try {
                $payments->syncFromStripe($payment);
            } catch (Throwable $e) {
                $this->warn("Payment {$payment->id}: {$e->getMessage()}");
            }
        }

        // Sessions that never reached Stripe have nothing to ask about.
        Payment::where('status', 'pending')->where('expires_at', '<', now())
            ->where('stripe_session_id', 'not like', 'cs_%')->get()
            ->each(fn (Payment $p) => $payments->markExpired($p));

        $refunded = $payments->owedRefunds()->filter(fn (Payment $p) => $payments->refund($p))->count();

        $this->info("Checked {$stale->count()} pending payments, completed {$refunded} owed refunds.");

        return self::SUCCESS;
    }
}
