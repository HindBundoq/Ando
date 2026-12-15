<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Ramsey\Uuid\Uuid;

// Every Wishly notification is in-app: a title, a short line and a link.
abstract class AppNotification extends Notification
{
    abstract protected function title(): string;

    abstract protected function body(): string;

    protected function url(): ?string
    {
        return null;
    }

    protected function icon(): string
    {
        return 'gift';
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title(),
            'body' => $this->body(),
            'url' => $this->url(),
            'icon' => $this->icon(),
        ];
    }

    // A fixed id for scheduled notifications: a retried job hits the primary key instead of sending twice.
    public function withKey(string $key): static
    {
        $this->id = Uuid::uuid5(Uuid::NAMESPACE_URL, 'wishly:'.$key)->toString();

        return $this;
    }
}
