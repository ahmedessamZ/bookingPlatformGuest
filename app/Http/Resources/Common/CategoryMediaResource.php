<?php

namespace App\Http\Resources\Common;

use App\Enum\MediaOptions;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryMediaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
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
