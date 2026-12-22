<?php

namespace App\Http\Requests\Api\V1;

class PropertyRequestDetailsRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'property_id' => 'required|integer|exists:properties,id',
            'full_name' => 'required|string|max:191',
            'email' => 'required|email|max:191',
            'phone' => 'required|string|max:191',
            'address' => 'required|string|max:255',
            'message' => 'required|string',
        ];
    }
}
