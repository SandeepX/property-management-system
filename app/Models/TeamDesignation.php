<?php

namespace App\Models;

use App\Traits\HasActiveStatus;
use Illuminate\Database\Eloquent\Model;

class TeamDesignation extends Model
{
    use HasActiveStatus;

    // get members  for the designations
    public function teamMembers()
    {
        return $this->hasMany('App\Models\TeamMember', 'designation_id');
    }
}
