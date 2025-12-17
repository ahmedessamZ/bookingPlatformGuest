<?php

namespace App\Http\Resources\Api\V1\Guest\Experience;

use App\Traits\HasPagination;
use Illuminate\Http\Resources\Json\ResourceCollection;


class GetExperienceDetailsCollection extends ResourceCollection
{
    use HasPagination;
    private  $experience;
    private $suggestedExperiences;

    /**
     * @param $experience
     * @param $suggestedExperiences
     */
    public function __construct($experience, $suggestedExperiences)
    {
        $this->experience = $experience;
        $this->suggestedExperiences = $suggestedExperiences;
    }
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {

        $data = [
            "experience" => new ShowExperienceResource($this->experience),
            "suggested_experiences" => GetSuggestedExperiencesResource::collection($this->suggestedExperiences),
        ];

        return $data;
    }
}
