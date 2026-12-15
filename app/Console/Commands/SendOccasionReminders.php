<?php

namespace App\Console\Commands;

use App\Models\UserOccasion;
use App\Notifications\OccasionReminder;
use Illuminate\Console\Command;

class SendOccasionReminders extends Command
{
    use SendsOnce;

    protected $signature = 'occasions:remind';

    protected $description = 'Remind followers about personal occasions happening in 3 days';

    public function handle(): int
    {
        $target = now()->startOfDay()->addDays(config('wishly.occasion_reminder_days_before'));
        $sent = 0;

        $occasions = UserOccasion::with(['occasion', 'user.followers'])
            ->where('remind_followers', true)
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->get()
            ->filter(fn (UserOccasion $uo) => $uo->nextDate()?->equalTo($target));

        foreach ($occasions as $userOccasion) {
            foreach ($userOccasion->user->followers as $follower) {
                if (! $follower->is_active || ! $follower->occasion_reminders) {
                    continue;
                }

                $key = "occasion-reminder:{$userOccasion->id}:{$target->toDateString()}:{$follower->id}";
                $sent += (int) $this->sendOnce($follower, new OccasionReminder($userOccasion), $key);
            }
        }

        $this->info("Sent {$sent} occasion reminders.");

        return self::SUCCESS;
    }
}
