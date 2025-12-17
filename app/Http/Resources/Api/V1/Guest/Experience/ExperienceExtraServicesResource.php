<?php

namespace App\Http\Resources\Api\V1\Guest\Experience;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExperienceExtraServicesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => (string)$this->id,
            'name' => getLocalizedKey($this, "name"),
            'price' => $this->price,
            'price_after' => $this->price_after,
            'quantity' => $this->pivot->booked_quantity ?? 0,
        ];
    }

}
