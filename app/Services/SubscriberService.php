<?php

namespace App\Services;

use App\Models\Subscriber;
use Illuminate\Support\Str;

class SubscriberService
{
    public function __construct(protected NotificationService $notifications) {}

    /**
     * Subscribe an email address.
     *
     * @return string "already" when an active subscriber exists, otherwise "subscribed".
     */
    public function subscribe(string $email): string
    {
        $isOldSubscriber = Subscriber::where('email', $email)->first();

        if ($isOldSubscriber) {
            if ($isOldSubscriber->status) {
                return 'already';
            }

            $isOldSubscriber->delete();
        }

        $subscriber = new Subscriber;
        $subscriber->email = $email;
        $subscriber->token = Str::random(40);
        $subscriber->status = false;
        $subscriber->save();

        $this->notifications->sendSubscriberConfirmation($subscriber);

        return 'subscribed';
    }

    public function unsubscribe(string $email): bool
    {
        $subscriber = Subscriber::where('email', $email)->first();

        if (! $subscriber) {
            return false;
        }

        $subscriber->delete();

        return true;
    }

    public function confirm(string $token): Subscriber
    {
        $subscriber = Subscriber::where('token', $token)->firstOrFail();
        $subscriber->verify();
        $subscriber->save();

        return $subscriber;
    }
}
