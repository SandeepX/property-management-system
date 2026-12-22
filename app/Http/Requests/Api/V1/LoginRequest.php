<?php

namespace App\Http\Requests\Api\V1;

class LoginRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'email' => 'nullable|required_without:phone|email|max:191',
            'phone' => 'nullable|required_without:email|string|max:191',
            'password' => 'required|string',
            'device_token' => 'nullable|string',
        ];
    }
}
