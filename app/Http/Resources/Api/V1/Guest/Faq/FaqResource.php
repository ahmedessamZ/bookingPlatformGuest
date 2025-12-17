<?php

namespace App\Http\Resources\Api\V1\Guest\Faq;


use Illuminate\Http\Resources\Json\JsonResource;

class FaqResource extends JsonResource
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
            'question' => getLocalizedKey($this, 'question'),
            'answer' => getLocalizedKey($this, 'answer'),
        ];
    }
}
