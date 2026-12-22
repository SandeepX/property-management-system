<?php

namespace App\Http\Resources;

use App\Http\Resources\Concerns\ReturnsOkStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyReviewResource extends JsonResource
{
    use ReturnsOkStatus;

    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // return parent::toArray($request);
        $user = $this->user_id ? User::find($this->user_id) : null;

        return [
            'id' => $this->id,
            'property_id' => $this->property_id,
            'user_id' => $this->user_id,
            'client_rating' => $this->client_rating,
            'client_message' => $this->client_message,
            'client_name' => $user?->name,
            'client_email' => $user?->email,
            'client_image' => photoToUrl($user?->user_image, '/common/images/'),
            'created_at' => $this->created_at?->format('Y-m-d H: i: s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H: i: s'),
        ];
    }

    /**
     * Get additional data that should be returned with the resource array.
     *
     * @param  Request  $request
     * @return array
     */
    public function with($request)
    {
        return [
            'error' => false,
            'code' => 200,
        ];
    }
}
