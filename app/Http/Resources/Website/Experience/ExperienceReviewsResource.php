<?php

namespace App\Http\Resources\Website\Experience;

use App\Http\Resources\Common\MediaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExperienceReviewsResource extends JsonResource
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
            'image' => new MediaResource($this->user?->getProfilePictureAttribute()),
            'name' => $this->user?->first_name . " " . $this->user?->last_name,
            'description' =>  $this->description,
            'rate' => $this->rate,
            'date' => $this->created_at->format('M Y'),
            'images' => $this->getMedia('image')->map(function ($media) {
                return new MediaResource($media);
            }),
        ];
    }
}
