<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\PropertySubCategory;

class PropertyTypeResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            "id"                      => $this->id,
            "name"                    => $this->name,
            "slug"                    => $this->slug,
            "description"             => $this->description,
            $this->mergeWhen(!is_null($this->propertySubCategories), [
                "property_sub_categpries" => PropertySubCategoryResource::collection($this->propertySubCategories),
            ]),
        ];
    }

    public function with($request)
    {
        return [
            'error' => false,
            'code' => 200
        ];
    }
}
