<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyGallery extends Model
{
    //
    // Get the property that owns the images.
    public function property(){
        return $this->belongsTo('App\Models\Property', 'property_id');
    }
}
