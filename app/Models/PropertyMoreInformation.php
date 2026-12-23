<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyMoreInformation extends Model
{
    public function property()
    {
        return $this->belongsTo('App\Models\Property', 'property_id')->withDefault();
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id')->withDefault();
    }

    public function manager()
    {
        return $this->belongsTo('App\Models\User', 'manager_id')->withDefault();
    }

}
