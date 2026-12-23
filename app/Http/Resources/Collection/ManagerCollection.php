<?php

namespace App\Http\Resources\Collection;

use App\Http\Resources\ManagerResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ManagerCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => ManagerResource::collection($this->collection)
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
