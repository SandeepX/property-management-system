<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyDocument extends Model
{
    /**
     * Get the property that owns the information.
     */
    public function property()
    {
        return $this->belongsTo('App\Models\Property', 'property_id');
    }
}
