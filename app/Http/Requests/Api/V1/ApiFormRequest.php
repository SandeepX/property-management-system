<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Base class for every API Form Request.
 *
 * The legacy mobile API always answered validation failures with HTTP 200 and
 * an envelope of {error: true, code: 404, errors: {...}, message: "..."}.
 * Keeping that contract avoids breaking installed clients while still moving
 * validation out of controllers and repositories.
 */
abstract class ApiFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'error' => true,
            'code' => 404,
            'errors' => $validator->errors(),
            'message' => $validator->errors()->first(),
        ]));
    }
}
