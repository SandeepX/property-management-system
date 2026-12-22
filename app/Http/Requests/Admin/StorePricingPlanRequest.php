<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorePricingPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'plan_name' => 'required|max:191|unique:pricing_plans,plan_name',
            'price' => 'required',
            'price_postfix' => 'required|max:191',
            'features' => 'required|array|min:2',
            'features.*' => 'max:191',
        ];
    }

    public function messages(): array
    {
        return [
            'features.min' => 'Please Fill At Least One Feature.',
            'features.*.max' => 'Features may not contain more than 191 characters.',
        ];
    }
}
