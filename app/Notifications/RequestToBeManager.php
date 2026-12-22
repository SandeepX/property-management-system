<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RequestToBeManager extends Notification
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
            'message' => ' has requested to be a manager',
            'action' => route('admin.manager.request'),
            'user' => $this->normalUser,
        ];
    }
}
