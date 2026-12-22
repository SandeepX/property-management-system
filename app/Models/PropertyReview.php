<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyReview extends Model
{
    /**
     * Get the property status that owns the reviews.
     */
    public function property()
    {
        return $this->belongsTo('App\Models\Property','property_id');
    }

    /**
     * Get the user that owns the review.
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User','user_id');
    }

}
