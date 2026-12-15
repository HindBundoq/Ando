<?php

namespace App\Notifications;

use App\Models\GroupGift;

class GroupGiftCompleted extends AppNotification
{
    public function __construct(public GroupGift $groupGift) {}

    protected function title(): string
    {
        return 'Gift Together is fully funded';
    }

    protected function body(): string
    {
        $item = $this->groupGift->wishlistItem;

        return "{$item->product->name} for {$item->user->first_name} is funded and the order is placed.";
    }

    protected function url(): ?string
    {
        return route('group-gifts.show', $this->groupGift);
    }

    protected function icon(): string
    {
        return 'people';
    }
}
