<?php

namespace App\Http\Requests\Api\V1;

class RegisterUserRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:191',
            'email' => 'required|email|max:191|unique:users,email',
            'password' => 'required|string|min:6',
            'province_id' => 'required',
            'district_id' => 'required',
            'municipality_id' => 'required',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:191',
            'device_token' => 'nullable|string',
        ];
    }
}
