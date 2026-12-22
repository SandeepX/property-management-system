<?php

namespace App\Http\Requests\Api\V1;

class RatePropertyRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'property_id' => 'required|integer|exists:properties,id',
            'rating' => 'nullable|numeric',
            'comment' => 'nullable|string',
        ];
    }
}
