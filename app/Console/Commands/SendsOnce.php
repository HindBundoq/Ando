<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\AppNotification;
use Illuminate\Database\UniqueConstraintViolationException;

trait SendsOnce
{
    protected function sendOnce(User $user, AppNotification $notification, string $key): bool
    {
        try {
            $user->notify($notification->withKey($key));

            return true;
        } catch (UniqueConstraintViolationException) {
            return false;
        }
    }
}
