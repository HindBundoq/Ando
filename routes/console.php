<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('occasions:remind')->dailyAt('09:00')->withoutOverlapping();
Schedule::command('occasions:digest')->monthlyOn(1, '09:00')->withoutOverlapping();
Schedule::command('group-gifts:process')->hourly()->withoutOverlapping();
Schedule::command('subscriptions:remind')->dailyAt('10:00')->withoutOverlapping();
Schedule::command('payments:reconcile')->everyTenMinutes()->withoutOverlapping();
