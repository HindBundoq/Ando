<?php

namespace App\Notifications;

use App\Models\GroupGift;

class GroupGiftCancelled extends AppNotification
{
    public function __construct(public GroupGift $groupGift) {}

    protected function title(): string
    {
        return 'Group gift cancelled';
    }

    protected function body(): string
    {
        $why = match ($this->groupGift->cancel_reason) {
            'expired' => 'the deadline passed before it was fully funded',
            'out_of_stock' => 'the gift became unavailable',
            default => 'it was cancelled',
        };

        return "{$this->groupGift->wishlistItem->product->name}: {$why}. Contributions are refunded.";
    }

    protected function url(): ?string
    {
        return route('group-gifts.show', $this->groupGift);
    }

    protected function icon(): string
    {
        return 'x-circle';
    }
}
