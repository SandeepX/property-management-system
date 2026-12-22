<?php

namespace App\Http\Requests\Api\V1;

class UpdateFloorRequest extends StoreFloorRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'floor_id' => 'required|integer|exists:property_floor_plans,id',
        ]);
    }
}
