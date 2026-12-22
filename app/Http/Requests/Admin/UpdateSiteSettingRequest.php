<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_title' => 'required|max:191',
            'site_subtitle' => 'required|max:191',
            'site_logo' => 'sometimes|nullable|image',
            'site_favicon' => 'sometimes|nullable|image',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required',
            'description' => 'required',
        ];
    }
}
