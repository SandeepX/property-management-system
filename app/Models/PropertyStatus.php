<?php

namespace App\Models;

use App\Traits\HasActiveStatus;
use Illuminate\Database\Eloquent\Model;

class PropertyStatus extends Model
{
    use HasActiveStatus;

    public function properties()
    {
        return $this->hasMany('App\Models\Property', 'property_status_id');
    }
}
