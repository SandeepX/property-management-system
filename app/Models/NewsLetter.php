<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsLetter extends Model
{
    public function scopePublished($query)
    {
        return $query->where('isPublished', true);
    }

    public function scopeDraft($query)
    {
        return $query->where('isPublished', false);
    }

    public function scopeLatestFirst($query)
    {
        return $query->latest();
    }
}
