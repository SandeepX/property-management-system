<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class ContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|max:191',
            'email' => 'required|email',
            'subject' => 'required|max:191',
            'phone' => 'required|max:191',
            'message' => 'required',
        ];
    }
}
