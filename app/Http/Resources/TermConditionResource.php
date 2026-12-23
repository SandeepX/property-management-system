<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TermConditionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            "id"          => $this->id,
            "topic"       => $this->topic,
            "description" => $this->description,
            "created_at"  => $this->created_at,
            "updated_at"  => $this->updated_at,
        ];
    }

    public function with($request)
    {
        return [
            'error' => false,
            'code' => 200
        ];
    }
}
