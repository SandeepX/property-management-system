<?php

namespace App\Http\Requests\Api\V1;

class ManagerRequestRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'property_id' => 'required|integer|exists:properties,id',
            'manager_email' => 'required|email|max:191',
        ];
    }
}
