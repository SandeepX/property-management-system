<?php

namespace App\Traits;

/**
 * Reusable query scopes for models with a boolean "status" column.
 */
trait HasActiveStatus
{
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('status', false);
    }

    public function scopeLatestFirst($query)
    {
        return $query->latest();
    }
}
