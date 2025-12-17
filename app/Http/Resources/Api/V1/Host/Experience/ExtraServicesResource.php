<?php

namespace App\Http\Resources\Api\V1\Host\Experience;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExtraServicesResource extends JsonResource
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
            'name_en' => $this->name_en,
            'name_ar' => $this->name_ar,
            'price' => (float)$this->price,
            'price_after' => (float)$this->price_after,
            'quantity' => $this->available_quantity ?? 0,
        ];
    }
}
