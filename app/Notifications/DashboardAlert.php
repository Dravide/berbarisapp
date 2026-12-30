<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class DashboardAlert extends Notification
{
    public function __construct(
        public string $title,
        public string $body,
        public string $url = '#',
        public string $icon = 'ti-bell',
        public string $color = 'primary',
        public string $category = 'general',
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
            'url' => $this->url,
            'icon' => $this->icon,
            'color' => $this->color,
            'category' => $this->category,
        ];
    }
}
