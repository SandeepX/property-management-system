<?php

namespace App\Services;

use App\Models\ContactMessage;

class ContactMessageService
{
    public function __construct(protected NotificationService $notifications) {}

    public function store(array $data): ContactMessage
    {
        $message = new ContactMessage;
        $message->name = $data['name'];
        $message->email = $data['email'];
        $message->subject = $data['subject'];
        $message->phone = $data['phone'];
        $message->message = $data['message'];
        $message->save();

        $this->notifications->notifyAdminsOfContactMessage($message);

        return $message;
    }
}
