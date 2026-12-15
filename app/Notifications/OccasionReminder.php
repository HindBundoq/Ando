<?php

namespace App\Notifications;

use App\Models\UserOccasion;

class OccasionReminder extends AppNotification
{
    public function __construct(public UserOccasion $userOccasion) {}

    protected function title(): string
    {
        return "{$this->userOccasion->user->first_name}'s {$this->userOccasion->occasion->name} is in 3 days";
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
