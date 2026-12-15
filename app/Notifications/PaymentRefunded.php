<?php

namespace App\Notifications;

use App\Models\Payment;
use App\Support\Money;

class PaymentRefunded extends AppNotification
{
    public function __construct(public Payment $payment) {}

    protected function title(): string
    {
        return 'Refund issued';
    }

    protected function body(): string
    {
        return Money::format($this->payment->amount).' has been refunded to your card (test mode).';
    }

    protected function icon(): string
    {
        return 'arrow-counterclockwise';
    }
}
