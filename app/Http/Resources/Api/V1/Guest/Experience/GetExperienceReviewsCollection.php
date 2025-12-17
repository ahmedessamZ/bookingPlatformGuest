<?php

namespace App\Http\Resources\Api\V1\Guest\Experience;

use App\Traits\HasPagination;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;


class GetExperienceReviewsCollection extends ResourceCollection
{
    use HasPagination;

    private $experience;
    private $reviews;
    /**
     * @var mixed
     */
    private $paginated;

    /**
     * @param $experience
     */
    public function __construct($experience, $reviews, $paginated = false)
    {
        $this->experience = $experience;
        $this->reviews = $reviews;
        $this->paginated = $paginated;
    }

    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        $data = [
            "experience" => new GetReviewedExperienceResource($this->experience),
            "reviews" => ExperienceReviewsResource::collection($this->reviews),
        ];

        if ($this->paginated) {
            $data['pagination'] = $this->getPaginationData($this->reviews);
        }
        return $data;
    }
}
