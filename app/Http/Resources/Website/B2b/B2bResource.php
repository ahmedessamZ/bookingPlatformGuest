<?php

namespace App\Http\Resources\Website\B2b;

use App\Enum\B2bEnum;
use App\Http\Resources\Common\MediaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class B2bResource extends JsonResource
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
            'slug' => $this->slug,
            'title' => getLocalizedKey($this, 'title'),
            'content' => getLocalizedKey($this, 'description'),
            'type' => B2bEnum::from($this->type)->getLabel(),
            'date' => $this->created_at->locale(app()->getLocale())->translatedFormat('M d, Y'),
            'image' => new MediaResource($this->getFirstMedia('b2b-image')),
            'cover' => new MediaResource($this->getFirstMedia('b2b-cover')),
            'url' => route('b2b.show', ['slug' => $this->slug]),
        ];
    }
}
