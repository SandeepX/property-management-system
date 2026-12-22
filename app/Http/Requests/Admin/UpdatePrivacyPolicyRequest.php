<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePrivacyPolicyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'topic' => 'required|max:191',
            'description' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'topic.required' => 'Please fill topic.',
            'topic.max' => 'Topic may not contain more than 191 characters.',
            'description.required' => 'Please fill description.',
        ];
    }
}
