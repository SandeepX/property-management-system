<?php

namespace App\Models;

use App\Services\NotificationService;
use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    protected $fillable = [
        'token',
    ];

    public function sendConfirmationMail(Subscriber $subscriber)
    {
        app(NotificationService::class)->sendSubscriberConfirmation($subscriber);
    }

    public function verify()
    {
        $this->token = null;
        $this->status = 1;
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
