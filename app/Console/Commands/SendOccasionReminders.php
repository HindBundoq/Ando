<?php

namespace App\Console\Commands;

use App\Models\UserOccasion;
use App\Notifications\OccasionReminder;
use Illuminate\Console\Command;

class SendOccasionReminders extends Command
{
    use SendsOnce;

    protected $signature = 'occasions:remind';

    protected $description = 'Remind followers about personal occasions at their selected reminder interval';

    public function handle(): int
    {
        $today = now()->startOfDay();
        $sent = 0;

        $occasions = UserOccasion::with(['occasion', 'user.followers'])
            ->where('remind_followers', true)
            ->whereIn('visibility', ['public', 'followers'])
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->get()
            ->filter(fn (UserOccasion $uo) => $uo->nextDate($today)?->equalTo($today->copy()->addDays($uo->reminder_days)));

        foreach ($occasions as $userOccasion) {
            $target = $today->copy()->addDays($userOccasion->reminder_days);
            foreach ($userOccasion->user->followers as $follower) {
                if (! $follower->is_active || ! $follower->occasion_reminders) {
                    continue;
                }

                $key = "occasion-reminder:{$userOccasion->id}:{$target->toDateString()}:{$follower->id}";
                $sent += (int) $this->sendOnce($follower, new OccasionReminder($userOccasion, $userOccasion->reminder_days), $key);
            }
        }

        $this->info("Sent {$sent} occasion reminders.");

        return self::SUCCESS;
    }
}
