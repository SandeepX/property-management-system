<?php

namespace App\Http\Requests\Frontend\UserProfile;

use App\Http\Requests\Concerns\HandlesLegacyValidation;
use Illuminate\Foundation\Http\FormRequest;

class UpdateContactRequest extends FormRequest
{
    use HandlesLegacyValidation;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone' => 'required',
        ];
    }

    protected function legacyFlash(): array
    {
        return ['phone' => 'phone'];
    }
}
