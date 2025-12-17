<?php

namespace App\Http\Resources\Api\V1\Guest\Experience;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetFilterEnumResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        $local = request()->header('Accept-Language') ?? app()->getLocale();

        return [
            'value'=>$this->value,
            'title' => $this->resource->getTitle($local),
        ];
    }
}

