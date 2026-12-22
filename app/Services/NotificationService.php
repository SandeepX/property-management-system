<?php

namespace App\Services;

use App\Models\ContactMessage;
use App\Enums\ManagerRequestType;
use App\Notifications\ContactMessageNotificaiton;
use App\Notifications\ManagerRequestNotification;
use App\Notifications\PropertyVerificationRequestNotification;
use App\Notifications\RequestToBeManager;
use App\Notifications\UserNotification;
use App\Notifications\UserRegisteredNotification;
use App\Models\Property;
use App\Models\SiteSetting;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Throwable;

/**
 * Centralises every outbound mail and notification so controllers, services,
 * repositories and models never talk to the mailer or notification bus directly.
 */
class NotificationService
{
    public function siteSetting(): SiteSetting
    {
        $setting = SiteSetting::query()->first();

        if (! $setting) {
            $setting = new SiteSetting;
            $setting->site_title = config('app.name', 'Property Management');
            $setting->email = config('mail.from.address', 'noreply@example.com');
        }

        return $setting;
    }

    /* ---------------------------------------------------------------------
     | Transactional email
     | -------------------------------------------------------------------*/

    public function sendRegistrationConfirmation(User $user): void
    {
        $setting = $this->siteSetting();

        $this->sendTemplate('partials.mail-confirm-userverify', $user->email, 'Confirm Registration', [
            'email' => $user->email,
            'route_link' => route('fe.confirmRegister', [$user->id, $user->token]),
            'setting' => $setting,
        ], $setting);
    }

    public function sendWelcomeEmail(User $user): void
    {
        $setting = $this->siteSetting();

        $this->sendTemplate('partials.mail-welcomeuser', $user->email, 'Welcome To '.$setting->site_title, [
            'email' => $user->email,
            'user_name' => $user->name,
            'route_link' => route('fe.getLoginForm'),
            'setting' => $setting,
        ], $setting);
    }

    public function sendSubscriberConfirmation(Subscriber $subscriber): void
    {
        $setting = $this->siteSetting();

        $this->sendTemplate('partials.mail-confirm-subscribe', $subscriber->email, 'Confirm Subscription', [
            'email' => $subscriber->email,
            'route_link' => route('fe.confirmSubscription', $subscriber->token),
            'setting' => $setting,
            'site_setting' => $setting,
        ], $setting);
    }

    /**
     * Render a blade template and send it via the configured mailer.
     */
    protected function sendTemplate(string $view, ?string $to, string $subject, array $data, SiteSetting $setting): void
    {
        if (empty($to)) {
            return;
        }

        $from = $setting->email ?: config('mail.from.address');

        try {
            Mail::send($view, $data, function ($message) use ($to, $subject, $from) {
                if (! empty($from)) {
                    $message->from($from);
                }
                $message->to($to)->subject($subject);
            });
        } catch (Throwable $e) {
            Log::warning('Unable to send email: '.$e->getMessage(), ['to' => $to, 'view' => $view]);
        }
    }

    /* ---------------------------------------------------------------------
     | Admin notifications
     | -------------------------------------------------------------------*/

    /**
     * @return Collection<int, User>
     */
    protected function superAdmins()
    {
        return User::role('Super Admin')->get();
    }

    public function notifyAdminsOfNewUser(User $normalUser): void
    {
        Notification::send($this->superAdmins(), new UserRegisteredNotification($normalUser));
    }

    public function notifyAdminsOfManagerRequest(User $normalUser, ManagerRequestType|string $requestType, Property $property): void
    {
        Notification::send($this->superAdmins(), new ManagerRequestNotification($normalUser, $requestType, $property));
    }

    public function notifyAdminsOfRequestToBeManager(User $user): void
    {
        Notification::send($this->superAdmins(), new RequestToBeManager($user));
    }

    public function notifyAdminsOfContactMessage(ContactMessage $message): void
    {
        Notification::send($this->superAdmins(), new ContactMessageNotificaiton($message));
    }

    public function notifyAdminsOfPropertyVerification(Property $property): void
    {
        $route = route('admin.request.verification');
        $msg = 'Verification request for the property "'.$property->title.'"';

        Notification::send($this->superAdmins(), new PropertyVerificationRequestNotification($property, $route, $msg));
    }

    public function notifyAdminsOfPropertyFeatureRequest(Property $property): void
    {
        $route = route('admin.request.featured');
        $msg = 'Feature request for the property "'.$property->title.'"';

        Notification::send($this->superAdmins(), new PropertyVerificationRequestNotification($property, $route, $msg));
    }

    /* ---------------------------------------------------------------------
     | Direct user notifications & push
     | -------------------------------------------------------------------*/

    public function sendUserNotification($msg, $route, $image, $user, $androidMessage = null): void
    {
        if (empty($user) || (is_object($user) && isset($user->exists) && ! $user->exists)) {
            return;
        }

        Notification::send($user, new UserNotification($msg, $route, $image, $user, $androidMessage));
    }

    public function pushAndroid($userOrToken, string $message, array $androidMessage = []): void
    {
        $token = is_object($userOrToken) ? ($userOrToken->device_token ?? null) : $userOrToken;

        if (empty($token)) {
            return;
        }

        try {
            androidPushNotification($token, $message, $androidMessage);
        } catch (Throwable $e) {
            Log::warning('Unable to send Android push notification: '.$e->getMessage());
        }
    }

    public function notifyUserOfPropertyStatusChange(Property $property, string $message): void
    {
        $information = $property->information;
        $user = $information && $information->exists ? $information->user : null;

        if (! $user || ! $user->exists) {
            return;
        }

        $androidMessage = [
            'message' => $message,
            'user_image' => photoToUrl($property->featured_image, '/common/images/'),
            'property_id' => $property->id,
            'property_slug' => $property->slug,
            'notification_type' => 'PropertyApproved',
        ];

        $this->sendUserNotification($message, '#', $property->featured_image, $user, $androidMessage);
        $this->pushAndroid($user, $message, $androidMessage);
    }

    public function notifyUserOfCompletedManagerRequest(Property $property): void
    {
        $information = $property->information;
        $user = $information && $information->exists ? $information->user : null;

        if (! $user || ! $user->exists) {
            return;
        }

        $message = 'Manager Request for the "'.$property->title.'" property has been completed.';

        $androidMessage = [
            'message' => $message,
            'user_image' => photoToUrl($property->featured_image, '/common/images/'),
            'notification_type' => 'UserManagerRequestApproved',
        ];

        $this->sendUserNotification($message, route('user.property.manager.index'), $property->featured_image, $user, $androidMessage);
        $this->pushAndroid($user, $message, $androidMessage);
    }

    public function notifyManagerOfAssignment(Property $property): void
    {
        $information = $property->information;
        $manager = $information && $information->exists ? $information->manager : null;

        if (! $manager || ! $manager->exists) {
            return;
        }

        $message = 'You have been assigned as a manager for the property "'.$property->title.'"';

        $androidMessage = [
            'message' => $message,
            'user_image' => photoToUrl($property->featured_image, '/common/images/'),
            'notification_type' => 'ManagerRequestApproved',
        ];

        $this->sendUserNotification($message, route('manager.property.index'), $property->featured_image, $manager, $androidMessage);
        $this->pushAndroid($manager, $message, $androidMessage);
    }
}
