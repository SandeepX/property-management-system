<?php

namespace App\Http\Requests\Api\V1;

class UpdateSocialLinksRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'facebook' => 'required|string',
            'twitter' => 'required|string',
            'linkedin' => 'required|string',
            'instagram' => 'required|string',
        ];
    }
}
