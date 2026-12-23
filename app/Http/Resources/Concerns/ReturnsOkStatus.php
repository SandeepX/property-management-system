<?php

namespace App\Http\Resources\Concerns;

use Illuminate\Http\Resources\Json\ResourceResponse;

trait ReturnsOkStatus
{
    public function toResponse($request)
    {
        return (new ResourceResponse($this))->toResponse($request)->setStatusCode(200);
    }
}
