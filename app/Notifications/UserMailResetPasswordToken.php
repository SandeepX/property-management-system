<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserMailResetPasswordToken extends Notification
{
    use Queueable;

    public $token;

    public function __construct($token)
    {
        $this->token = $token;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Reset your password')
            ->line('Hey, did you forget your password? Click the button to reset it.')
            ->action('Reset Password', route('user.password.reset', $this->token))
            ->line('Thank you for being a friend');
    }

    public function toArray($notifiable)
    {
        return [];
    }
}
