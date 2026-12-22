<?php

namespace App\Models;

use App\Traits\HasActiveStatus;
use Illuminate\Database\Eloquent\Model;

class PropertySubCategory extends Model
{
    use HasActiveStatus;

    //
    public function propertyCategories()
    {
        return $this->belongsToMany('App\Models\PropertyCategory', 'category_subcategory', 'subcategory_id', 'category_id')->withTimestamps();
    }

    /**
     * Get the properties for the subcategory.
     */
    public function properties()
    {
        return $this->hasMany('App\Models\Property', 'property_subcategory_id');
    }
}
