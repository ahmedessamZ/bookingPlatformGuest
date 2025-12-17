<?php

namespace App\Http\Resources\Api\V1\Guest\Experience;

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
            'image' => new MediaResource($this->user->getProfilePictureAttribute()),
            'name' => $this->user->first_name . " " .$this->user->last_name,
            'description' =>  $this->description,
            'rate' => $this->rate,

        ];
    }

}
