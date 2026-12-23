<?php

namespace App\Traits;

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
