<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|max:191',
            'email' => 'required|email|max:191|unique:users,email,'.auth()->id(),
            'user_image' => 'sometimes|nullable|image',
            'role' => 'required|exists:roles,id',
        ];
    }
}
