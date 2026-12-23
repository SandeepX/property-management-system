<?php

namespace App\CustomServices;

use App\Services\NotificationService;

class VerificationRequestService
{
    public static function sendVerificationRequestNotificationsToaAdmin($property)
    {
        app(NotificationService::class)->notifyAdminsOfPropertyVerification($property);
    }
}
