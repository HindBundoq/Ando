<?php

namespace App\Notifications;

use App\Models\Order;

class GiftSent extends AppNotification
{
    public function __construct(public Order $order) {}

    protected function title(): string
    {
        return 'Your gift is on its way';
    }

    protected function body(): string
    {
        return "{$this->order->product->name} for {$this->order->recipient->first_name} is paid. We'll keep you posted.";
    }

    protected function url(): ?string
    {
        return route('orders.show', $this->order);
    }
}
