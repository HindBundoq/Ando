<?php

namespace App\Notifications;

class MonthlyDigest extends AppNotification
{
    /**
     * @param  array<int, string>  $lines
     */
    public function __construct(public string $month, public array $lines) {}

    protected function title(): string
    {
        return "Occasions in {$this->month}";
    }

    protected function body(): string
    {
        return implode(' · ', $this->lines);
    }

    protected function url(): ?string
    {
        return route('occasions.index');
    }

    protected function icon(): string
    {
        return 'calendar-event';
    }
}
