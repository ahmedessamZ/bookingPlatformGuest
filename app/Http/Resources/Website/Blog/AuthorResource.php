<?php

namespace App\Http\Resources\Website\Blog;

use App\Http\Resources\Common\MediaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthorResource extends JsonResource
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
            'name' => getLocalizedKey($this, 'name'),
            'avatar' => new MediaResource($this->getFirstMedia('avatar')),
        ];
    }
}
