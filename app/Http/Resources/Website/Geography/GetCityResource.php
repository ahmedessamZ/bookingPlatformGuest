<?php

namespace App\Http\Resources\Website\Geography;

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
        ];
    }
}
