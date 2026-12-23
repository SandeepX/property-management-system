<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyAddress extends Model
{
    public function property()
    {
        return $this->belongsTo('App\Models\Property', 'property_id');
    }

    public function province(){
        return $this->belongsTo('App\Models\Province', 'province_id');
    }

    public function district(){
        return $this->belongsTo('App\Models\District', 'district_id');
    }

    public function municipal(){
        return $this->belongsTo('App\Models\Municipal', 'municipality_id');
    }
}
