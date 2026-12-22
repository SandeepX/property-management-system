<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAboutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|max:191',
            'ceo_message' => 'required',
            'ceo_image' => 'sometimes|nullable|image',
            'bg_image' => 'sometimes|nullable|image',
            'overview' => 'required',
            'our_mission' => 'required',
            'our_vision' => 'required',
            'our_statements' => 'required',
        ];
    }
}
