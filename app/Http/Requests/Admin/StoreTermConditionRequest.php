<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreTermConditionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'topics' => 'required|array',
            'topics.*' => 'required|max:191',
            'descriptions' => 'required|array',
            'descriptions.*' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'topics.required' => 'Please fill all the topics..',
            'topics.*.required' => 'Please fill all the topics.',
            'topics.*.max' => 'Topics may not contain more than 191 characters.',
            'descriptions.required' => 'Please fill description.',
            'descriptions.*.required' => 'Please fill all the descriptions.',
        ];
    }
}
