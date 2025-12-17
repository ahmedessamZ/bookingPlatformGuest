<?php

namespace App\Http\Resources\Api\V1\Host\Reviews;

use App\Enum\ExperienceMediaType;
use App\Enum\UserMediaType;
use App\Http\Resources\Api\V1\Guest\Experience\GetExperienceGalleryResource;
use App\Http\Resources\Common\MediaResource;
use App\Http\Resources\Website\Media\GetMediaResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HostReviewsResource extends JsonResource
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
            'name' => $this->user->full_name,
            'date' => Carbon::parse($this->created_at)->format('d/m/Y'),
            'rate' => (string)$this->rate,
            'description' => $this->description,
            'reviewer_image' => new MediaResource($this->user->getFirstMedia(UserMediaType::PROFILE_PICTURE->value)),
            'experience_images' => GetExperienceGalleryResource::collection($this->experience->getMedia('experiences_galleries'))
        ];
    }
}
