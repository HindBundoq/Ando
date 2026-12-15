<?php

namespace App\Support;

// JOD has 3 decimals: 1 JOD = 1000 fils. Stripe also expects fils.
class Money
{
    public static function toFils(string|int|float|null $amount): int
    {
        return (int) round(((float) $amount) * 1000);
    }

    public static function fromFils(int $fils): string
    {
        return number_format($fils / 1000, 3, '.', '');
    }

    public static function format(string|int|float|null $amount): string
    {
        return number_format((float) $amount, 3).' '.config('wishly.currency');
    }

    public static function isValidStep(string|int|float $amount): bool
    {
        return self::toFils($amount) % self::toFils(config('wishly.amount_step')) === 0;
    }
}
