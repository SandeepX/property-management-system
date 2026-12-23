<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyFloorPlan extends Model
{
    public function property(){
        return $this->belongsTo('App\Models\Property', 'property_id');
    }
}
