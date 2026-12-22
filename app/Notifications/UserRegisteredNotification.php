<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class UserRegisteredNotification extends Notification
{
    use Queueable;

    public $normalUser;

    public function __construct($user)
    {
        $this->normalUser = $user;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'user_id' => $this->normalUser['id'],
            'message' => 'New user has been registered.',
        ];
    }
}
