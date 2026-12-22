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

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'status',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'status' => 'boolean',
    ];

    /**
     * Send a password reset email to the user.
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new UserMailResetPasswordToken($token));
    }

    // get propertyInfos for the user
    public function propertyInformations()
    {
        return $this->hasMany('App\Models\PropertyMoreInformation', 'user_id');
    }

    // get manager requests for the user
    public function userRequests()
    {
        return $this->hasMany('App\Models\ManagerRequest', 'user_id');
    }

    // get manager requests for the manager
    public function managerRequests()
    {
        return $this->hasMany('App\Models\ManagerRequest', 'manager_id');
    }

    // get property reviews for the user
    public function propertyReviews()
    {
        return $this->hasMany('App\Models\PropertyReview', 'user_id');
    }

    // get fav properties of the user
    public function favProperties()
    {
        return $this->belongsToMany('App\Models\Property', 'user_fav_properties',
            'user_id', 'property_id')->withTimestamps();
    }

    // get blog reviews for the user
    public function blogReviews()
    {
        return $this->hasMany('App\Models\BlogReview', 'user_id');
    }

    /* ---------------------------------------------------------------------
     | Query scopes
     | -------------------------------------------------------------------*/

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

    /**
     * Legacy convenience wrappers. Email and notification delivery is handled
     * by App\Services\NotificationService so models stay free of transport logic.
     */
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
