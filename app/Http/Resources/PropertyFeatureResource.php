<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PropertyFeatureResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            "id"          => $this->id,
            "title"       => $this->title,
            "slug"        => $this->slug,
            "description" => $this->description
        ];
    }
}
