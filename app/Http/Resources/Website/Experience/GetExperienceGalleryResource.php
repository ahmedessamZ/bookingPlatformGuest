<?php

namespace App\Http\Resources\Website\Experience;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetExperienceGalleryResource extends JsonResource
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
            'path' => $this->getUrl(),
            'path_thumbnail' => $this->isVideo() ? asset('images/video-thumbnail.png') : $this->getUrl(),
            'mime_type' => $this->mime_type,

        ];
    }

    private function isVideo()
    {
        return str_starts_with($this->mime_type, 'video/');
    }
}
