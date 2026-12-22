<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BlogTag extends Model
{
    public function blogs()
    {
        return $this->belongsToMany('App\Blog', 'blogs-tags',
            'tag_id', 'blog_id')->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
