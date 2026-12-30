<?php

namespace App\Support;

use App\Models\Eventner;
use App\Models\User;
use App\Notifications\DashboardAlert;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class InAppNotifier
{
    private static ?bool $tableReady = null;

    public static function notifyEventner(
        ?Eventner $eventner,
        string $title,
        string $body,
        string $url,
        string $icon = 'ti-bell',
        string $color = 'primary',
        string $category = 'general',
    ): void {
        if (! $eventner || ! $eventner->user_id || ! self::hasNotificationsTable()) {
            return;
        }

        try {
            $user = $eventner->relationLoaded('user') ? $eventner->user : User::find($eventner->user_id);
            if (! $user) {
                return;
            }

            $user->notify(new DashboardAlert($title, $body, $url, $icon, $color, $category));
        } catch (\Throwable $e) {
            Log::warning('InAppNotifier::notifyEventner failed: ' . $e->getMessage());
        }
    }

    public static function notifyAdmins(
        string $title,
        string $body,
        string $url,
        string $icon = 'ti-bell',
        string $color = 'warning',
        string $category = 'admin',
    ): void {
        if (! self::hasNotificationsTable()) {
            return;
        }

        try {
            $admins = User::whereIn('role', ['Admin', 'admin'])->where('is_active', true)->get();
            foreach ($admins as $admin) {
                $admin->notify(new DashboardAlert($title, $body, $url, $icon, $color, $category));
            }
        } catch (\Throwable $e) {
            Log::warning('InAppNotifier::notifyAdmins failed: ' . $e->getMessage());
        }
    }

    private static function hasNotificationsTable(): bool
    {
        if (app()->runningUnitTests()) {
            return Schema::hasTable('notifications');
        }

        if (self::$tableReady === null) {
            self::$tableReady = Schema::hasTable('notifications');
        }

        return self::$tableReady;
    }
}
