<?php

namespace App\Support;

use Illuminate\Support\Carbon;

// One rule for every date: recurring repeats yearly on the same month and day.
class OccasionDate
{
    public static function next(?Carbon $date, bool $recurring, ?Carbon $from = null): ?Carbon
    {
        if ($date === null) {
            return null;
        }

        $from = ($from ?? now())->copy()->startOfDay();

        if (! $recurring) {
            return $date->copy()->startOfDay()->gte($from) ? $date->copy()->startOfDay() : null;
        }

        $candidate = self::onYear($date, $from->year);

        return $candidate->lt($from) ? self::onYear($date, $from->year + 1) : $candidate;
    }

    // 29 February falls back to 28 February in non-leap years.
    private static function onYear(Carbon $date, int $year): Carbon
    {
        $day = min($date->day, Carbon::create($year, $date->month, 1)->daysInMonth);

        return Carbon::create($year, $date->month, $day)->startOfDay();
    }
}
