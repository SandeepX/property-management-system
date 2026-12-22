<?php

namespace App\Http\Requests\Api\V1;

class FilterPropertyRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'status' => 'nullable',
            'type' => 'nullable',
            'bedrooms' => 'nullable',
            'bathrooms' => 'nullable',
            'min_price' => 'nullable|numeric',
            'max_price' => 'nullable|numeric',
            'min_area' => 'nullable|numeric',
            'max_area' => 'nullable|numeric',
            'address' => 'nullable',
            'additional_features' => 'nullable|array',
            'additional_features.*' => 'nullable',
            'search_key' => 'nullable|string',
        ];
    }
}
