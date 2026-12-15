<?php

namespace App\Console\Commands;

use App\Models\Store;
use App\Notifications\SubscriptionExpiring;
use Illuminate\Console\Command;

class SendSubscriptionReminders extends Command
{
    use SendsOnce;

    protected $signature = 'subscriptions:remind';

    protected $description = 'Remind vendors 3 days before and on the day their subscription ends';

    public function handle(): int
    {
        $today = now()->startOfDay();
        $inThreeDays = $today->copy()->addDays(config('wishly.subscription.reminder_days_before'));
        $sent = 0;

        $stores = Store::where('status', 'approved')->whereNotNull('subscription_ends_at')->with('owner')->get();

        foreach ($stores as $store) {
            $endDay = $store->subscription_ends_at->copy()->startOfDay();

            $stage = match (true) {
                $endDay->equalTo($inThreeDays) => 'before',
                $endDay->equalTo($today) => 'on-day',
                default => null,
            };

            if ($stage) {
                $key = "subscription-{$stage}:{$store->id}:{$endDay->toDateString()}";
                $sent += (int) $this->sendOnce($store->owner, new SubscriptionExpiring($store), $key);
            }
        }

        $this->info("Sent {$sent} subscription reminders.");

        return self::SUCCESS;
    }
}
