<?php

namespace App\Http\Requests\Admin\Property;

use App\Http\Requests\Concerns\HandlesLegacyValidation;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertyRequest extends FormRequest
{
    use HandlesLegacyValidation;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('property');

        return [
            'title' => 'required|max:191|unique:properties,title,'.$id,
            'property_type' => 'required',
            'property_status' => 'required',
            'description' => 'required',
            'price' => 'required|integer',
            'price_postfix' => 'nullable|max:191',
            'area_size' => 'required|integer',
            'area_size_postfix' => 'required|max:191',
            'featured_image' => 'sometimes|nullable|image',
            'address' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'province' => 'nullable',
            'district' => 'nullable',
            'municipal' => 'nullable',
            'bedrooms' => 'nullable|integer',
            'bathrooms' => 'nullable|integer',
            'garages' => 'nullable|integer',
            'year_built' => 'nullable',
            'front_face' => 'nullable',
            'back_face' => 'nullable',
            'additional_features' => 'nullable|array',
            'additional_features.*' => 'nullable',
            'property_features' => 'nullable|array',
            'property_features.*' => 'nullable',
            'gallery_images' => 'sometimes|nullable|array',
            'gallery_images.*' => 'image',
        ];
    }

    protected function legacyFlash(): array
    {
        return ['oldFields' => array_filter((array) $this->additional_features)];
    }
}
