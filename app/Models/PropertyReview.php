<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyReview extends Model
{
    public function property()
    {
        return $this->belongsTo('App\Models\Property','property_id');
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User','user_id');
    }

}
