<?php

namespace App\Notifications;

use App\Models\Review;

class ReviewRejected extends AppNotification
{
    public function __construct(public Review $review) {}

    protected function title(): string
    {
        return 'Your review was not published';
    }

    protected function body(): string
    {
        return "Your review of {$this->review->product->name} breaks our guidelines. You can edit it or keep only the stars.";
    }

    protected function url(): ?string
    {
        return route('orders.show', $this->review->order_id);
    }

    protected function icon(): string
    {
        return 'chat-square-text';
    }
}
