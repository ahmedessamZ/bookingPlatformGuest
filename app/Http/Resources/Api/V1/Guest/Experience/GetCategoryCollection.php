<?php

namespace App\Http\Resources\Api\V1\Guest\Experience;

use App\Traits\HasPagination;
use Illuminate\Http\Resources\Json\ResourceCollection;


class GetCategoryCollection extends ResourceCollection
{
    use HasPagination;
    private  $categories;
    private bool $paginated;

    /**
     * Create a new resource instance.
     *
     * @param $categories
     * @param bool $paginated
     */
    public function __construct($categories, bool $paginated)
    {
        $this->categories = $categories;
        $this->paginated = $paginated;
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
        ];

        if ($this->paginated) {
            $data['pagination'] = $this->getPaginationData($this->categories);
        }
        return $data;
    }
}
