<?php

namespace App\Http\Resources\Api\V1\Guest\Experience;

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
            'id' => (string)$this->id,
            'path' => $this->getUrl(),
            'path_thumbnail' => $this->isVideo() ? asset('images/video-thumbnail.png') : $this->getUrl('thumb'),
            'mime_type' => $this->mime_type,
            'is_featured' => $this->getCustomProperty("is_featured") ?? false,
            'is_video' => $this->isVideo(),
        ];
    }

    private function isVideo()
    {
        return str_starts_with($this->mime_type, 'video/');
    }


}


