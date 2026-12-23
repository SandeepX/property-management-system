<?php

namespace App\Models;

use App\Enums\UserManagerStatus;
use App\Notifications\UserMailResetPasswordToken;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'status',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'status' => 'boolean',
    ];

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new UserMailResetPasswordToken($token));
    }

    public function propertyInformations()
    {
        return $this->hasMany('App\Models\PropertyMoreInformation', 'user_id');
    }

    public function userRequests()
    {
        return $this->hasMany('App\Models\ManagerRequest', 'user_id');
    }

    public function managerRequests()
    {
        return $this->hasMany('App\Models\ManagerRequest', 'manager_id');
    }

    public function propertyReviews()
    {
        return $this->hasMany('App\Models\PropertyReview', 'user_id');
    }

    public function favProperties()
    {
        return $this->belongsToMany('App\Models\Property', 'user_fav_properties',
            'user_id', 'property_id')->withTimestamps();
    }

    public function blogReviews()
    {
        return $this->hasMany('App\Models\BlogReview', 'user_id');
    }


    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeManagers($query)
    {
        return $query->role('Manager');
    }

    public function scopeSuperAdmins($query)
    {
        return $query->role('Super Admin');
    }

    public function scopePendingManagerRequests($query)
    {
        return $query->where('manager_status', UserManagerStatus::Pending->value);
    }

    public function sendConfirmationMail(User $user)
    {
        app(NotificationService::class)->sendRegistrationConfirmation($user);
    }

    public function sendWelcomeEmail(User $user)
    {
        app(NotificationService::class)->sendWelcomeEmail($user);
    }

    public function verify()
    {
        $this->token = null;
        $this->status = 1;
        $this->email_verified_at = Carbon::now();
    }

    public function sendNotificationsToAdmin($normalUser)
    {
        app(NotificationService::class)->notifyAdminsOfNewUser($normalUser);
    }

    public function sendManagerRequestNotificationsToAdmin($normalUser, $requestType, $property)
    {
        app(NotificationService::class)
            ->notifyAdminsOfManagerRequest($normalUser, $requestType, $property);
    }
}
