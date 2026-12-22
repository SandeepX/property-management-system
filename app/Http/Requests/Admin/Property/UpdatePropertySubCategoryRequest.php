<?php

namespace App\Http\Requests\Admin\Property;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertySubCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('subcategory');

        return [
            'name' => 'required|unique:property_sub_categories,name,'.$id,
            'category' => 'required',
        ];
    }
}
