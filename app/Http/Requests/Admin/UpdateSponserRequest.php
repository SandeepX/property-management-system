<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSponserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_name' => 'required|max:191',
            'company_website' => 'sometimes|nullable|url',
            'company_logo' => 'sometimes|nullable|image',
        ];
    }
}
