<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{
    public function blogs()
    {
        return $this->hasMany('App\Models\Blog', 'category_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
