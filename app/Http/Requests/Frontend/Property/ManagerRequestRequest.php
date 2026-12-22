<?php

namespace App\Http\Requests\Frontend\Property;

use App\Http\Requests\Concerns\HandlesLegacyValidation;
use Illuminate\Foundation\Http\FormRequest;

class ManagerRequestRequest extends FormRequest
{
    use HandlesLegacyValidation;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'property' => 'required',
            'manager' => 'required|email',
        ];
    }

    protected function legacyFlash(): array
    {
        return ['tabName' => 'manager_nav'];
    }
}
