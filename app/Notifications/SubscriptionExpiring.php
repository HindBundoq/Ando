<?php

namespace App\Notifications;

use App\Models\Store;

class SubscriptionExpiring extends AppNotification
{
    public function __construct(public Store $store) {}

    protected function title(): string
    {
        return $this->store->subscription_ends_at->isPast() ? 'Your subscription has ended' : 'Your subscription ends in 3 days';
    }

    protected function body(): string
    {
        return $this->store->subscription_ends_at->isPast()
            ? 'Your gifts are hidden from shoppers until you renew. Existing orders still need fulfilling.'
            : 'Renew now to keep your gifts visible.';
    }

    protected function url(): ?string
    {
        return route('vendor.subscription');
    }

    protected function icon(): string
    {
        return 'exclamation-circle';
    }
}
