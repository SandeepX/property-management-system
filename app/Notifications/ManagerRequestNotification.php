<?php

namespace App\Notifications;

use App\Enums\ManagerRequestType;
use App\Models\ManagerRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ManagerRequestNotification extends Notification
{
    use Queueable;

    public $normalUser;

    public $requestType;

    public $property;

    public function __construct($user, ManagerRequestType|string $requestType, $property)
    {
        $this->normalUser = $user;
        $this->requestType = $requestType instanceof ManagerRequestType
            ? $requestType
            : ManagerRequestType::tryFrom((string) $requestType);
        $this->property = $property;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $managerRequest = ManagerRequest::where('property_id', $this->property['id'])->first();

        $route = $managerRequest ? route('admin.request.single', $managerRequest->id) : '#';

        $message = $this->requestType
            ? $this->requestType->message()
            : 'has requested a manager change';

        $message .= ' for '.$this->property['title'].'.';

        return [
            'message' => $message,
            'action' => $route,
            'user' => $this->normalUser,
        ];
    }
}
