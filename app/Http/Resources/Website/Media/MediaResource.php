<?php

namespace App\Http\Resources\Website\Media;

use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id' => (string)$this->id,
            'path' => $this->getUrl(),
            'path_thumbnail' => $this->getUrl(),
            'mime_type' => $this->mime_type,
        ];
    }
}
