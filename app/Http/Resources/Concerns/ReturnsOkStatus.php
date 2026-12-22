<?php

namespace App\Http\Resources\Concerns;

use Illuminate\Http\Resources\Json\ResourceResponse;

/**
 * Legacy API endpoints always answered with HTTP 200, even when a resource
 * wrapped a freshly created model (Laravel defaults that case to 201).
 */
trait ReturnsOkStatus
{
    public function toResponse($request)
    {
        return (new ResourceResponse($this))->toResponse($request)->setStatusCode(200);
    }
}
