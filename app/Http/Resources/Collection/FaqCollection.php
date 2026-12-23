<?php

namespace App\Http\Resources\Collection;

use App\Http\Resources\FaqResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class FaqCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => FaqResource::collection($this->collection)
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
