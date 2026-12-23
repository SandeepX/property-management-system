<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PropertyImageResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            "id"          => $this->id,
            "property_id" => $this->property_id,
            "image"       => photoToUrl($this->image, '/common/images/'),
        ];
    }
}
