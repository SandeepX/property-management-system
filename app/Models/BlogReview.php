<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogReview extends Model
{
    //

    /**
     * Get the blog that owns the reviews.
     */
    public function blog()
    {
        return $this->belongsTo('App\Models\Blog','blog_id');
    }

    /**
     * Get the user that owns the review.
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User','user_id');
    }
}
