<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyFeature extends Model
{
    //
    public function properties()
    {
        return $this->belongsToMany('App\Models\Property','property_propertyfeature',
            'feature_id', 'property_id')->withTimestamps();
    }
}
