<?php

namespace App\Http\Requests\Frontend\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'phone' => 'required',
            'province' => 'required',
            'district' => 'required',
            'municipal' => 'required',
            'address' => 'required',
        ];
    }
}
