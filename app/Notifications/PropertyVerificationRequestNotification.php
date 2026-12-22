<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PropertyVerificationRequestNotification extends Notification
{
    use Queueable;

    public $property;

    public $route;

    public $message;

    public function __construct($property, $route, $msg)
    {
        $this->property = $property;
        $this->route = $route;
        $this->message = $msg;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'message' => $this->message,
            'action' => $this->route,
            'property' => $this->property,
        ];
    }
}
