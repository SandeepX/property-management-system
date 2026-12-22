<?php

namespace App\Http\Requests\Admin\Team;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDesignationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('designation');

        return [
            'title' => 'required|unique:team_designations,title,'.$id,
            'sorting_order' => 'required|numeric|unique:team_designations,sorting_order,'.$id,
        ];
    }
}
