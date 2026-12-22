<?php

namespace App\Http\Requests\Frontend\UserProfile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBasicInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required',
            'name' => 'required|max:191',
            'phone' => 'required',
            'address' => 'required',
            'personal_info' => 'nullable|string',
            'user_image' => 'sometimes|nullable|image',
        ];
    }
}
