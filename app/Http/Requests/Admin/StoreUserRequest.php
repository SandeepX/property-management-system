<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:191',
            'email' => 'required|email|string|max:191|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'user_image' => 'sometimes|nullable|image',
            'role' => 'required|exists:roles,id',
        ];
    }
}
