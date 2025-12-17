<?php

namespace App\Http\Resources\Website\Media;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetMediaResource extends JsonResource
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
            'title' => $this->title,
            'url' => $this->video_url,
            'image' => new MediaResource($this->getFirstMedia('logo')),
        ];
    }
}
