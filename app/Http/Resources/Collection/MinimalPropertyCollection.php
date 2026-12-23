<?php

namespace App\Http\Resources\Collection;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\MinimalPropertyResource;

class MinimalPropertyCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => MinimalPropertyResource::collection($this->collection)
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
