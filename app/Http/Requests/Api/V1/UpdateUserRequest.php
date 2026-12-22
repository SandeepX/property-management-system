<?php

namespace App\Http\Requests\Api\V1;

class UpdateUserRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:191',
            'name' => 'required|string|max:191',
            'phone' => 'required|string|max:191',
            'address' => 'required|string|max:255',
            'province_id' => 'nullable',
            'district_id' => 'nullable',
            'municipality_id' => 'nullable',
            'personal_info' => 'nullable|string',
            'mobile' => 'nullable|string|max:191',
            'user_image' => 'nullable|string',
        ];
    }
}
