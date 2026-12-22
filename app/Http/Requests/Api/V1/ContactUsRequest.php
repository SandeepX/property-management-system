<?php

namespace App\Http\Requests\Api\V1;

class ContactUsRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:191',
            'email' => 'required|email|max:191',
            'subject' => 'required|string|max:191',
            'phone' => 'required|string|max:191',
            'message' => 'required|string',
        ];
    }
}
