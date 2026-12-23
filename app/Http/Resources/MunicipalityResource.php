<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MunicipalityResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            "id"             => $this->id,
            "district_id"    => $this->district_id,
            "municipal_name" => $this->municipal_name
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
