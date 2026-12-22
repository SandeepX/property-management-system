<?php

namespace App\CustomServices;

use App\Services\NotificationService;

/**
 * @deprecated Use App\Services\NotificationService directly.
 */
class VerificationRequestService
{
    public static function sendVerificationRequestNotificationsToaAdmin($property)
    {
        app(NotificationService::class)->notifyAdminsOfPropertyVerification($property);
    }
}
