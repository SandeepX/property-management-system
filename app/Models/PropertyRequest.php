<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyRequest extends Model
{
    /**
     * The property this enquiry belongs to.
     */
    public function property()
    {
        return $this->belongsTo('App\Models\Property', 'property_id');
    }
}
