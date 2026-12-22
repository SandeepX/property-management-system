<?php

namespace App\Http\Requests\Api\V1;

class StoreFloorRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'property_id' => 'required|integer|exists:properties,id',
            'floor_title' => 'required|string|max:191',
            'floor_description' => 'nullable|string',
            'floor_price' => 'required|numeric',
            'floor_price_postfix' => 'nullable|string|max:191',
            'floor_area_size' => 'required|numeric',
            'floor_area_size_postfix' => 'required|string|max:191',
            'floor_bedrooms' => 'required|integer',
            'floor_bathrooms' => 'required|integer',
            'floor_image' => 'nullable|string',
        ];
    }
}
