<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFaqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('faq');

        return [
            'question' => 'required|unique:faqs,question,'.$id,
            'answer' => 'required',
        ];
    }
}
