<?php

namespace App\Notifications;

use App\Models\Order;

class GiftReceived extends AppNotification
{
    public function __construct(public Order $order) {}

    protected function title(): string
    {
        return 'Someone sent you a gift';
    }

    protected function body(): string
    {
        $from = $this->order->sender?->first_name ?? 'Your friends';

        return "{$from} gifted you {$this->order->product->name}.";
    }

    protected function url(): ?string
    {
        return route('orders.show', $this->order);
    }

    protected function icon(): string
    {
        return 'heart';
    }
}
