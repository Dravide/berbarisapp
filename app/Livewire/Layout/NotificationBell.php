<?php

namespace App\Livewire\Layout;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Computed;
use Livewire\Component;

class NotificationBell extends Component
{
    public int $limit = 12;

    #[Computed]
    public function notificationsReady(): bool
    {
        return Auth::check() && Schema::hasTable('notifications');
    }

    #[Computed]
    public function unreadCount(): int
    {
        if (! $this->notificationsReady) {
            return 0;
        }

        return Auth::user()->unreadNotifications()->count();
    }

    #[Computed]
    public function items()
    {
        if (! $this->notificationsReady) {
            return collect();
        }

        return Auth::user()
            ->notifications()
            ->latest()
            ->limit($this->limit)
            ->get();
    }

    public function openNotification(string $id)
    {
        if (! $this->notificationsReady) {
            return null;
        }

        $notification = Auth::user()->notifications()->where('id', $id)->first();
        if (! $notification) {
            return null;
        }

        if ($notification->read_at === null) {
            $notification->markAsRead();
        }

        $url = $notification->data['url'] ?? null;
        unset($this->unreadCount, $this->items);

        if ($url && $url !== '#') {
            return $this->redirect($url);
        }

        return null;
    }

    public function markAllAsRead(): void
    {
        if (! $this->notificationsReady) {
            return;
        }

        Auth::user()->unreadNotifications->markAsRead();
        unset($this->unreadCount, $this->items);
    }

    public function clearRead(): void
    {
        if (! $this->notificationsReady) {
            return;
        }

        Auth::user()->readNotifications()->delete();
        unset($this->unreadCount, $this->items);
    }

    public function render()
    {
        return view('livewire.layout.notification-bell');
    }
}
