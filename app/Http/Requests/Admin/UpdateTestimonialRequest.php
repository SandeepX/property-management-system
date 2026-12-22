<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_name' => 'required|max:191',
            'client_company' => 'required|max:191',
            'client_image' => 'sometimes|nullable|image',
            'client_message' => 'required',
        ];
    }
}
