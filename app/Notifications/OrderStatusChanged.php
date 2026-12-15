<?php

namespace App\Notifications;

use App\Models\Order;

class OrderStatusChanged extends AppNotification
{
    public function __construct(public Order $order) {}

    protected function title(): string
    {
        return 'Gift '.$this->order->number().': '.str_replace('_', ' ', $this->order->status);
    }

    protected function body(): string
    {
        return "{$this->order->product->name} is now ".str_replace('_', ' ', $this->order->status).'.';
    }

    protected function url(): ?string
    {
        return route('orders.show', $this->order);
    }

    protected function icon(): string
    {
        return 'truck';
    }
}
