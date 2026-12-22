<?php

namespace App\Models;

use App\Traits\HasActiveStatus;
use Illuminate\Database\Eloquent\Model;

class PropertyCategory extends Model
{
    use HasActiveStatus;

    //
    public function propertySubCategories()
    {
        return $this->belongsToMany('App\Models\PropertySubCategory', 'category_subcategory', 'category_id', 'subcategory_id')->withTimestamps();
    }

    /**
     * Get the properties for the category.
     */
    public function properties()
    {
        return $this->hasMany('App\Models\Property', 'property_category_id');
    }
}
