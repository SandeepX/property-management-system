<?php

namespace App;

use App\Traits\HasActiveStatus;
use Illuminate\Database\Eloquent\Model;

class TeamDesignation extends Model
{
    use HasActiveStatus;

    // get members  for the designations
    public function teamMembers()
    {
        return $this->hasMany('App\TeamMember', 'designation_id');
    }
}
