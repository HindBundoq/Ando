<?php

namespace App\Console\Commands;

use App\Models\GroupGift;
use App\Notifications\GroupGiftDeadlineSoon;
use App\Services\GroupGiftService;
use App\Services\PaymentService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ProcessGroupGifts extends Command
{
    use SendsOnce;

    protected $signature = 'group-gifts:process';

    protected $description = 'Send deadline reminders and cancel expired group gifts with full refunds';

    public function handle(GroupGiftService $groupGifts, PaymentService $payments): int
    {
        $soon = now()->addDays(config('wishly.group_gift.reminder_days_before'));

        $dueForReminder = GroupGift::where('status', 'funding')->whereNull('reminder_sent_at')
            ->where('deadline_at', '<=', $soon)->where('deadline_at', '>', now())->get();

        foreach ($dueForReminder as $groupGift) {
            $claimed = GroupGift::whereKey($groupGift->id)->whereNull('reminder_sent_at')->update(['reminder_sent_at' => now()]);
            if (! $claimed) {
                continue;
            }

            foreach ($groupGifts->participants($groupGift) as $user) {
                $this->sendOnce($user, new GroupGiftDeadlineSoon($groupGift), "group-gift-reminder:{$groupGift->id}:{$user->id}");
            }
        }

        // Pending holds are settled first, so a payment made in the last minutes still counts.
        $expired = GroupGift::where('status', 'funding')->where('deadline_at', '<=', now())->get();

        foreach ($expired as $groupGift) {
            foreach ($groupGift->contributions()->where('status', 'pending')->get() as $pending) {
                rescue(fn () => $payments->syncFromStripe($pending), report: false);
            }

            $groupGift->refresh();
            if (! $groupGift->isFunding()) {
                continue;
            }

            $groupGifts->cancel($groupGift, 'expired', $payments);
        }

        $this->info(count($dueForReminder).' reminders checked, '.count($expired).' expired group gifts processed.');

        return self::SUCCESS;
    }
}
