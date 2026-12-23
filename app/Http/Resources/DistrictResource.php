<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DistrictResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            "id"            => $this->id,
            "province_id"   => $this->province_id,
            "district_name" => $this->district_name,
            "municipality"  => MunicipalityResource::collection($this->municipals),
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
