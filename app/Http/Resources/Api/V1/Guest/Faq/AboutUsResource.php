<?php

namespace App\Http\Resources\Api\V1\Guest\Faq;


use Illuminate\Http\Resources\Json\JsonResource;

class AboutUsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => getLocalizedKey($this, 'title'),
            'description' => getLocalizedKey($this, 'description'),
        ];
    }
}
