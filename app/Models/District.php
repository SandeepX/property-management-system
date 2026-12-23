<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    public function province(){
        return $this->belongsTo('App\Models\Province', 'province_id');
    }

    public function municipals(){
        return $this->hasMany('App\Models\Municipal','district_id');
    }

    public function propertyAddress(){
        return $this->hasMany('App\Models\PropertyAddress','district_id');
    }
}
