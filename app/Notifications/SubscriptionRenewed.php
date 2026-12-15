<?php

namespace App\Notifications;

use App\Models\Store;

class SubscriptionRenewed extends AppNotification
{
    public function __construct(public Store $store) {}

    protected function title(): string
    {
        return 'Subscription renewed';
    }

    protected function body(): string
    {
        return 'Active until '.$this->store->subscription_ends_at->format('j M Y').'.';
    }

    protected function url(): ?string
    {
        return route('vendor.subscription');
    }

    protected function icon(): string
    {
        return 'credit-card';
    }
}
