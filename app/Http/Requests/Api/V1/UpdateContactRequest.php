<?php

namespace App\Http\Requests\Api\V1;

class UpdateContactRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'phone' => 'required|string|max:191',
        ];
    }
}
