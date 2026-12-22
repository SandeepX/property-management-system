<?php

namespace App\Http\Requests\Admin\Team;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTeamMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|max:191',
            'team_category' => 'required',
            'designation' => 'required',
            'image' => 'sometimes|nullable|image',
        ];
    }
}
