<?php

namespace App\Http\Requests\Api\V1;

class UpdatePropertyInformationRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'property_id' => 'required|integer|exists:properties,id',
            'owner_name' => 'nullable|string|max:191',
            'owner_address' => 'nullable|string|max:255',
            'owner_contact' => 'nullable|string|max:191',
            'ref_owner_name_1' => 'nullable|string|max:191',
            'ref_owner_phone_1' => 'nullable|string|max:191',
            'ref_owner_name_2' => 'nullable|string|max:191',
            'ref_owner_phone_2' => 'nullable|string|max:191',
            'yt_url' => 'nullable|string',
            'yt_title' => 'nullable|string|max:191',
            'private_note' => 'nullable|string',
            'message' => 'nullable|string',
        ];
    }
}
