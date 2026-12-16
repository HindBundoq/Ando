<?php

namespace App\Notifications;

use App\Models\Store;

class StoreStatusChanged extends AppNotification
{
    public function __construct(public Store $store) {}

    protected function title(): string
    {
        return match ($this->store->status) {
            'approved' => 'Your store is approved',
            'rejected' => 'Your store application needs changes',
            'suspended' => 'Your store has been suspended',
            default => 'Store status updated',
        };
    }

    protected function body(): string
    {
        return match ($this->store->status) {
            'approved' => 'You can now publish gifts. Your free trial has started.',
            'rejected' => 'Reason: '.$this->store->rejection_reason,
            'suspended' => 'Your products are hidden. Contact toGift support.',
            default => '',
        };
    }

    protected function url(): ?string
    {
        return $this->store->owner->isPersonal() && ! $this->store->isApproved()
            ? route('vendor.application')
            : route('vendor.dashboard');
    }

    protected function icon(): string
    {
        return 'shop';
    }
}
