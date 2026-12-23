<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PropertyAddressResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            "id"              => $this->id,
            "province_id"     => $this->province_id,
            "district_id"    => $this->district_id,
            "municipality_id" => $this->municipality_id,
            "address"         => $this->address,
            "latitude"        => $this->latitude,
            "longitude"       => $this->longitude,
        ];
    }
}
