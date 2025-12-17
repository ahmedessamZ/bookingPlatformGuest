<?php

namespace App\Http\Resources\Api\V1\Host\Faq;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FaqResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'question' => getLocalizedKey($this, 'question'),
            'answer' => getLocalizedKey($this, 'answer'),
        ];
    }
}
