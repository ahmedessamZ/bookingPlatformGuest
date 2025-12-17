<?php

namespace App\Http\Resources\Api\V1\Guest\Experience;

use App\Traits\HasPagination;
use Illuminate\Http\Resources\Json\ResourceCollection;


class GetHomeCollection extends ResourceCollection
{
    use HasPagination;
    private  $categories;
    private $topRatedExperiences;
    private $featuredExperiences;
    private $hasNotifications;
    private $experiences;

    /**
     * @param $categories
     * @param $topRatedExperiences
     * @param $featuredExperiences
     * @param $hasNotifications
     */
    public function __construct($categories, $topRatedExperiences, $featuredExperiences, $hasNotifications, $experiences)
    {
        $this->categories = $categories;
        $this->topRatedExperiences = $topRatedExperiences;
        $this->featuredExperiences = $featuredExperiences;
        $this->hasNotifications = $hasNotifications;
        $this->experiences = $experiences;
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
            "categories" => GetCategoryResource::collection($this->categories),
            "featured" => GetExperienceResource::collection($this->featuredExperiences),
            "experiences" => GetExperienceResource::collection($this->experiences),
            "top_rated" => GetExperienceResource::collection($this->topRatedExperiences),
            "has_notifications" => $this->hasNotifications,
        ];

        return $data;
    }
}
