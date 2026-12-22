<?php

namespace App\Http\Requests\Frontend\UserProfile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSocialLinksRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'facebook' => 'required_without_all:twitter,linkedin,instagram',
            'twitter' => 'required_without_all:facebook,linkedin,instagram',
            'linkedin' => 'required_without_all:facebook,twitter,instagram',
            'instagram' => 'required_without_all:facebook,twitter,linkedin',
        ];
    }
}
