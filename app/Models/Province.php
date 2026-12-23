<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    public function districts(){
        return $this->hasMany('App\Models\District','province_id');
    }

    public function propertyAddress(){
        return $this->hasMany('App\Models\PropertyAddress','province_id');
    }
}
