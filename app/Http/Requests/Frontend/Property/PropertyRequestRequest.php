<?php

namespace App\Http\Requests\Frontend\Property;

use App\Http\Requests\Concerns\HandlesLegacyValidation;
use Illuminate\Foundation\Http\FormRequest;

class PropertyRequestRequest extends FormRequest
{
    use HandlesLegacyValidation;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|max:191',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required|max:191',
            'message' => 'required',
        ];
    }

    protected function legacyFlash(): array
    {
        return ['request' => 'request'];
    }
}
