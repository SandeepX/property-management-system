<?php

namespace App\Http\Requests\Api\V1;

class ProviderLoginRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'email' => 'nullable|required_without:phone|email|max:191',
            'phone' => 'nullable|required_without:email|string|max:191',
            'name' => 'nullable|string|max:191',
            'image' => 'nullable|string',
            'provider' => 'required|string|max:191',
            'provider_id' => 'required|string|max:191',
            'address' => 'nullable|string|max:255',
            'device_token' => 'nullable|string',
        ];
    }
}
