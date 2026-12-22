<?php

namespace App\Models;

use App\Enums\ManagerRequestType;
use Illuminate\Database\Eloquent\Model;

class ManagerRequest extends Model
{
    /**
     * Get the property that owns the managerRequest.
     */
    public function property()
    {
        return $this->belongsTo('App\Models\Property', 'property_id')->withDefault();
    }

    /**
     * Get the user that owns the managerRequest.
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id')->withDefault();
    }

    /**
     * Get the manager that owns the managerRequest.
     */
    public function manager()
    {
        return $this->belongsTo('App\Models\User', 'manager_id')->withDefault();
    }

    public function requestType(): ?ManagerRequestType
    {
        return ManagerRequestType::tryFrom((string) $this->request_type);
    }

    public function scopeIncomplete($query)
    {
        return $query->where('isCompleted', false);
    }

    public function scopeCompleted($query)
    {
        return $query->where('isCompleted', true);
    }

    public function scopeOfType($query, ManagerRequestType|string $type)
    {
        $value = $type instanceof ManagerRequestType ? $type->value : $type;

        return $query->where('request_type', $value);
    }

    public function scopeForProperty($query, $propertyId)
    {
        return $query->where('property_id', $propertyId);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForManager($query, $managerId)
    {
        return $query->where('manager_id', $managerId);
    }
}
