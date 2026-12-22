<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Preserves the legacy web behaviour of redirecting back with validation
 * errors, old input and any controller-specific flash/session context.
 */
trait HandlesLegacyValidation
{
    protected function failedValidation(Validator $validator): void
    {
        $redirect = redirect()->back()
            ->withErrors($validator)
            ->withInput();

        if (method_exists($this, 'legacyFlash')) {
            foreach ((array) $this->legacyFlash() as $key => $value) {
                $redirect->with($key, $value);
            }
        }

        throw new ValidationException($validator, $redirect);
    }
}
