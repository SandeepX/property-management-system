<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PropertyRequest extends Model
{
    /**
     * The property this enquiry belongs to.
     */
    public function property()
    {
        return $this->belongsTo('App\Property', 'property_id');
    }
}
