<?php

namespace App\Http\Requests\Frontend;

use App\Http\Requests\Concerns\HandlesLegacyValidation;
use Illuminate\Foundation\Http\FormRequest;

class BlogReviewRequest extends FormRequest
{
    use HandlesLegacyValidation;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_message' => 'required',
            'rating' => 'nullable',
        ];
    }

    protected function legacyFlash(): array
    {
        return ['review' => 'review'];
    }
}
