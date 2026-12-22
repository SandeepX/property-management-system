<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    //get districts  for the province
    public function districts(){
        return $this->hasMany('App\Models\District','province_id');
    }

    //get property Address  for the province
    public function propertyAddress(){
        return $this->hasMany('App\Models\PropertyAddress','province_id');
    }
}
