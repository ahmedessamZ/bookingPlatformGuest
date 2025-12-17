<?php

namespace App\Http\Resources\Api\V1\Host\Experience;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetCityResource extends JsonResource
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
            'id' => $this->id,
            'name' => getLocalizedKey($this, "name"),
            'name_en' => $this->name_en,
            'name_ar' => $this->name_ar
        ];
    }
}

