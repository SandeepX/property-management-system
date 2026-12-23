<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Municipal extends Model
{

    public function district(){
        return $this->belongsTo('App\Models\District', 'district_id');
    }

    public function propertyAddress(){
        return $this->hasMany('App\Models\PropertyAddress','municipality_id');
    }
}
