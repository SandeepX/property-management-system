<?php

namespace App\Http\Requests\Frontend\Property;

use App\Http\Requests\Concerns\HandlesLegacyValidation;
use Illuminate\Foundation\Http\FormRequest;

class FloorPlanRequest extends FormRequest
{
    use HandlesLegacyValidation;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'floor_title' => 'required|max:191',
            'floor_description' => 'required',
            'floor_price' => 'required|integer',
            'floor_price_postfix' => 'nullable|max:191',
            'floor_area_size' => 'required|integer',
            'floor_area_size_postfix' => 'required|max:191',
            'floor_bedrooms' => 'required',
            'floor_bathrooms' => 'required',
            'floor_image' => 'sometimes|nullable|image',
        ];
    }

    protected function legacyFlash(): array
    {
        return ['tabName' => 'floor-plan-id'];
    }
}
