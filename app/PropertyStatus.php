<?php

namespace App;

use App\Traits\HasActiveStatus;
use Illuminate\Database\Eloquent\Model;

class PropertyStatus extends Model
{
    use HasActiveStatus;

    //
    /**
     * Get the properties for the status.
     */
    public function properties()
    {
        return $this->hasMany('App\Property', 'property_status_id');
    }
}
