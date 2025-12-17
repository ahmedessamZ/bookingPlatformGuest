<?php

namespace App\Http\Resources\Api\V1\Guest\Experience;

use App\Http\Resources\Common\MediaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetHostUserDetailsResource extends JsonResource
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
            'name' => $this->first_name . " " .$this->last_name,
            'description' => getLocalizedKey($this, 'about_you'),
            'image' => new MediaResource($this->getProfilePictureAttribute()),

        ];
    }}
