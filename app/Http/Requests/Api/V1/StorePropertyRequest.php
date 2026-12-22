<?php

namespace App\Http\Requests\Api\V1;

class StorePropertyRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:191|unique:properties,title',
            'category_id' => 'required',
            'sub_category_id' => 'required',
            'property_status_id' => 'required',
            'price' => 'required|integer',
            'price_postfix' => 'nullable|string|max:191',
            'description' => 'nullable|string',
            'area_size' => 'required|numeric|between:0,1471810.99',
            'area_size_postfix' => 'required|string|max:191',
            'featured_image' => 'required|string',
            'address' => 'required|string|max:255',
            'latitude' => 'required',
            'longitude' => 'required',
            'province_id' => 'required',
            'district_id' => 'required',
            'municipality_id' => 'required',
            'status' => 'sometimes|boolean',
            'additional_features' => 'nullable|array',
            'additional_features.*' => 'nullable',
            'property_features' => 'nullable|array',
            'property_features.*' => 'nullable',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'string',
            'bedrooms' => 'nullable|integer',
            'bathrooms' => 'nullable|integer',
            'garages' => 'nullable|integer',
            'year_built' => 'nullable',
            'front_face' => 'nullable',
            'back_face' => 'nullable',
            'owner_name' => 'nullable|string|max:191',
            'owner_address' => 'nullable|string|max:255',
            'owner_contact' => 'nullable|string|max:191',
            'ref_owner_name_1' => 'nullable|string|max:191',
            'ref_owner_phone_1' => 'nullable|string|max:191',
            'ref_owner_name_2' => 'nullable|string|max:191',
            'ref_owner_phone_2' => 'nullable|string|max:191',
            'yt_url' => 'nullable|string',
            'yt_title' => 'nullable|string|max:191',
            'private_note' => 'nullable|string',
            'message' => 'nullable|string',
        ];
    }
}
