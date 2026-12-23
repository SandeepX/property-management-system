<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogReview extends Model
{

    public function blog()
    {
        return $this->belongsTo('App\Models\Blog','blog_id');
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User','user_id');
    }
}
