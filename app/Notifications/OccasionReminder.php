<?php

namespace App\Notifications;

use App\Models\UserOccasion;

class OccasionReminder extends AppNotification
{
    public function __construct(public UserOccasion $userOccasion, public int $days = 3) {}

    protected function title(): string
    {
        return __(':name — :occasion in :days day(s)', ['name' => $this->userOccasion->user->first_name, 'occasion' => __($this->userOccasion->occasion->name), 'days' => $this->days]);
    }

    protected function body(): string
    {
        return 'Have a look at their wishlist and send something meaningful.';
    }

    protected function url(): ?string
    {
        return route('profiles.show', $this->userOccasion->user);
    }

    protected function icon(): string
    {
        return 'calendar-heart';
    }
}
