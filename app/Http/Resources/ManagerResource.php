<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ManagerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $information = $this->information;
        $managerId = $information?->manager_id;
        $manager = $managerId ? User::find($managerId) : null;

        return [
            'id' => $this->id,
            'title' => $this->title,
            'property_id' => $this->property_id,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => $this->price,
            'price_postfix' => $this->price_postfix,
            'address' => $this->address?->address,
            'featured_image' => photoToUrl($this->featured_image, '/common/images/'),
            'status' => ($information?->isApprovedManager ?? 0) == 0 ? 'Pending' : 'Active',
            'manager_id' => $managerId,
            'manager_name' => $manager?->name,
            'manager_email' => $manager?->email,
        ];
    }
}
