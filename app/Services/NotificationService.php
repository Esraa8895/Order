<?php
namespace App\Services;

use App\Notifications\OperationFailedNotification;
use App\Notifications\OrderStatusChangedNotification;
use App\Notifications\UserCreatedNotification;
use Illuminate\Support\Facades\Notification;
use UserCreatedNotification as GlobalUserCreatedNotification;

class NotificationService
{

    public function notify(string $type, $user, array $data = [], ?array $channels = null, ?int $delay = null)
    {
        if (config("notifications.disabled.{$type}", false)) {
            return;
        }

        $notification = match ($type) {
            'order_status_changed' => new OrderStatusChangedNotification($data),
            'user_created' => new UserCreatedNotification($data),
            'operation_failed' => new OperationFailedNotification($data),
            default => null,
        };

        if (!$notification) {
            return;
        }

        if ($channels) {
            $notification->setChannels($channels);
        }

        if ($delay) {
            Notification::send($user, $notification->delay(now()->addSeconds($delay)));
        } else {
            $user->notify($notification);
        }
    }
}
