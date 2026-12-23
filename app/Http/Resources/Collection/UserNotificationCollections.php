<?php

namespace App\Http\Resources\Collection;

use App\Http\Resources\UserNotificationResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class UserNotificationCollections extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => UserNotificationResource::collection($this->collection)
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
