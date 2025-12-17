<?php

namespace App\Http\Resources\Api\V1\Guest\Upload;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class FileResource extends JsonResource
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
            'path' => Storage::disk("s3")->url($this->path),
            'mime_type' => $this->mime_type,
        ];
    }
}
