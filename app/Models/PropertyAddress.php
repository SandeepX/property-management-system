<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyAddress extends Model
{
    /**
     * Get the property that owns the address.
     */
    public function property()
    {
        return $this->belongsTo('App\Models\Property', 'property_id');
    }

    // Get the province that owns the property address.
    public function province(){
        return $this->belongsTo('App\Models\Province', 'province_id');
    }

    // Get the district that owns the property address.
    public function district(){
        return $this->belongsTo('App\Models\District', 'district_id');
    }

    // Get the municipal that owns the property address.
    public function municipal(){
        return $this->belongsTo('App\Models\Municipal', 'municipality_id');
    }
}
