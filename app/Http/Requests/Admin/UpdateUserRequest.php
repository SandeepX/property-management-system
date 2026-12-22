<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('user');

        return [
            'name' => 'required|max:191',
            'email' => 'required|email|max:191|unique:users,email,'.$id,
            'user_image' => 'sometimes|nullable|image',
            'role' => 'sometimes|nullable|exists:roles,id',
            'current_password' => 'sometimes|nullable|required_with:password',
            'password' => 'sometimes|nullable|required_with:current_password|string|min:6|confirmed',
        ];
    }
}
