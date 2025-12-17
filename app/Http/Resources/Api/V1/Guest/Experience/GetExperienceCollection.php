<?php

namespace App\Http\Resources\Api\V1\Guest\Experience;

use App\Traits\HasPagination;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;


class GetExperienceCollection extends ResourceCollection
{
    use HasPagination;

    private $experiences;
    private $paginated;

    /**
     * @param $experiences
     * @param $paginated
     */
    public function __construct($experiences, $paginated)
    {
        $this->experiences = $experiences;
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
            "experiences" => GetExperienceResource::collection($this->experiences),
        ];

        if ($this->paginated) {
            $data['pagination'] = $this->getPaginationData($this->experiences);
        }
        return $data;
    }
}
