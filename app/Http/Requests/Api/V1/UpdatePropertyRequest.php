<?php

namespace App\Http\Requests\Api\V1;

class UpdatePropertyRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'property_id' => 'required|integer|exists:properties,id',
            'title' => 'required|string|max:191',
            'category_id' => 'required',
            'sub_category_id' => 'required',
            'property_status_id' => 'required',
            'price' => 'required|integer',
            'price_postfix' => 'nullable|string|max:191',
            'description' => 'nullable|string',
            'area_size' => 'required|numeric|between:0,1471810.99',
            'area_size_postfix' => 'required|string|max:191',
            'featured_image' => 'nullable|string',
            'address' => 'required|string|max:255',
            'latitude' => 'required',
            'longitude' => 'required',
            'province_id' => 'required',
            'district_id' => 'required',
            'municipality_id' => 'required',
            'status' => 'sometimes|boolean',
            'additional_features' => 'nullable|array',
            'additional_features.*' => 'nullable',
            'property_features' => 'nullable|array',
            'property_features.*' => 'nullable',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'string',
            'bedrooms' => 'nullable|integer',
            'bathrooms' => 'nullable|integer',
            'garages' => 'nullable|integer',
            'year_built' => 'nullable',
            'front_face' => 'nullable',
            'back_face' => 'nullable',
        ];
    }
}
