<?php

namespace App\Http\Resources\Collection;

use App\Http\Resources\TermConditionResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TermConditionCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => TermConditionResource::collection($this->collection)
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
