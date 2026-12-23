<?php

namespace App\Http\Resources\Collection;

use App\Http\Resources\PropertyRequestResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PropertyRequestCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => PropertyRequestResource::collection($this->collection)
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
