<?php

namespace App\CustomServices;

use App\Services\NotificationService;

/**
 * @deprecated Use App\Services\NotificationService directly.
 */
class UserNotificationService
{
    public static function sendNotificationToUser($msg, $route, $image, $user, $androidMessage = null)
    {
        app(NotificationService::class)->sendUserNotification($msg, $route, $image, $user, $androidMessage);
    }
}
