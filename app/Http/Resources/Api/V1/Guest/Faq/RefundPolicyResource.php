<?php

namespace App\Http\Resources\Api\V1\Guest\Faq;


use Illuminate\Http\Resources\Json\JsonResource;

class RefundPolicyResource extends JsonResource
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
            'title' => getLocalizedKey($this, 'meta_title'),
            'content' => getLocalizedKey($this, 'html_code'),
        ];
    }
}
