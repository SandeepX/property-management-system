<?php

namespace App;

use App\Traits\HasActiveStatus;
use Illuminate\Database\Eloquent\Model;

class TeamCategory extends Model
{
    use HasActiveStatus;

    // get members  for the category
    public function teamMembers()
    {
        return $this->hasMany('App\TeamMember', 'category_id');
    }
}
