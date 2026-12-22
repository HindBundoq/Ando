<?php

namespace App\Console\Commands;

use App\Models\Occasion;
use App\Models\User;
use App\Notifications\MonthlyDigest;
use Illuminate\Console\Command;

class SendMonthlyDigest extends Command
{
    use SendsOnce;

    protected $signature = 'occasions:digest';

    protected $description = 'Send each user one summary of the occasions coming up this month';

    public function handle(): int
    {
        $start = now()->startOfMonth();
        $end = now()->endOfMonth();
        $inMonth = fn ($date) => $date && $date->between($start, $end);

        $public = Occasion::active()->public()->get()
            ->filter(fn (Occasion $o) => $inMonth($o->nextDate($start)))
            ->map(fn (Occasion $o) => $o->name.' ('.$o->nextDate($start)->format('j M').')');

        $sent = 0;

        User::where('role', 'user')->where('is_active', true)->where('occasion_reminders', true)
            ->with('following.userOccasions.occasion')
            ->chunkById(100, function ($users) use ($public, $inMonth, $start, &$sent) {
                foreach ($users as $user) {
                    $personal = $user->following
                        ->flatMap(fn (User $friend) => $friend->userOccasions
                            ->where('remind_followers', true)
                            ->whereIn('visibility', ['public', 'followers'])
                            ->filter(fn ($uo) => $inMonth($uo->nextDate($start)))
                            ->map(fn ($uo) => "{$friend->first_name}'s {$uo->occasion->name} (".$uo->nextDate($start)->format('j M').')'));

                    $lines = $public->concat($personal)->values()->all();
                    if ($lines === []) {
                        continue;
                    }

                    $key = "monthly-digest:{$user->id}:{$start->format('Y-m')}";
                    $sent += (int) $this->sendOnce($user, new MonthlyDigest($start->format('F'), $lines), $key);
                }
            });

        $this->info("Sent {$sent} monthly digests.");

        return self::SUCCESS;
    }
}
