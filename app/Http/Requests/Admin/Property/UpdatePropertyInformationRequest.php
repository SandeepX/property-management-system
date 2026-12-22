<?php

namespace App\Http\Requests\Admin\Property;

use App\Http\Requests\Concerns\HandlesLegacyValidation;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertyInformationRequest extends FormRequest
{
    use HandlesLegacyValidation;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required',
            'owner_name' => 'required|max:191',
            'owner_address' => 'required',
            'owner_contact' => 'required',
            'ref_owner_name_1' => 'required|max:191',
            'ref_owner_phone_1' => 'required',
            'ref_owner_name_2' => 'nullable|max:191',
            'ref_owner_phone_2' => 'nullable',
            'yt_url' => 'nullable',
            'yt_title' => 'nullable|max:191',
            'private_note' => 'nullable',
            'message' => 'nullable',
        ];
    }

    protected function legacyFlash(): array
    {
        return ['tabName' => 'more_info'];
    }
}
