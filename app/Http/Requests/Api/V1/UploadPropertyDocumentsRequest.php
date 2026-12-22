<?php

namespace App\Http\Requests\Api\V1;

class UploadPropertyDocumentsRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'property_id' => 'required|integer|exists:properties,id',
            'lal_purja' => 'nullable|string',
            'ghar_naksa' => 'nullable|string',
            'trace_naksa' => 'nullable|string',
            'blueprint' => 'nullable|string',
            'charkilla' => 'nullable|string',
            'tax_receipt' => 'nullable|string',
        ];
    }
}
