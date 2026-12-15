<?php

namespace App\Notifications;

use App\Models\Review;

class ReviewFlagged extends AppNotification
{
    public function __construct(public Review $review) {}

    protected function title(): string
    {
        return 'A review needs moderation';
    }

    protected function body(): string
    {
        return "Review on {$this->review->product->name}: {$this->review->ai_flag_reason}";
    }

    protected function url(): ?string
    {
        return route('admin.reviews.index');
    }

    protected function icon(): string
    {
        return 'flag';
    }
}
