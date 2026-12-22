<?php

namespace App\Http\Requests\Api\V1;

class ChangePasswordRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:6',
        ];
    }
}
