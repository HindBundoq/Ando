<?php

namespace App\Notifications;

use App\Models\GroupGift;
use App\Support\Money;

class GroupGiftDeadlineSoon extends AppNotification
{
    public function __construct(public GroupGift $groupGift) {}

    protected function title(): string
    {
        return 'A group gift closes soon';
    }

    protected function body(): string
    {
        $item = $this->groupGift->wishlistItem;

        return Money::format(Money::fromFils($this->groupGift->remainingFils()))." still needed for {$item->user->first_name}'s {$item->product->name}.";
    }

    protected function url(): ?string
    {
        return route('group-gifts.show', $this->groupGift);
    }

    protected function icon(): string
    {
        return 'hourglass-split';
    }
}
