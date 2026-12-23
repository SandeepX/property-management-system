<?php

namespace App\Models;

use App\Traits\HasActiveStatus;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasActiveStatus;

    public function category()
    {
        return $this->belongsTo('App\Models\TeamCategory', 'category_id');
    }

    public function designation()
    {
        return $this->belongsTo('App\Models\TeamDesignation', 'designation_id');
    }
}
