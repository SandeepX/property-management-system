<?php

namespace App\Http\Requests\Admin\Property;

use App\Http\Requests\Concerns\HandlesLegacyValidation;
use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    use HandlesLegacyValidation;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = 'required_without_all:lal_purja,ghar_naksa,trace_naksa,blueprint,charkilla,tax_receipt|max:5000|mimes:jpg,jpeg,png,doc,docx,odt,pdf';

        return [
            'lal_purja' => $rules,
            'ghar_naksa' => $rules,
            'trace_naksa' => $rules,
            'blueprint' => $rules,
            'charkilla' => $rules,
            'tax_receipt' => $rules,
        ];
    }

    protected function legacyFlash(): array
    {
        return ['tabName' => 'documents'];
    }
}
