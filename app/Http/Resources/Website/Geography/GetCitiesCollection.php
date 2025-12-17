<?php

namespace App\Http\Resources\Website\Geography;

use App\Traits\HasPagination;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;


class GetCitiesCollection extends ResourceCollection
{
    use HasPagination;
    private bool $paginated;

    /**
     * Create a new resource instance.
     *
     * @param $resource
     * @param bool $paginated
     */
    public function __construct($resource, bool $paginated)
    {
        parent::__construct($resource);
        $this->paginated = $paginated;
    }
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray(Request $request): array
    {
        $data = [
            'cities' => GetCityResource::collection($this->collection),
        ];

        if ($this->paginated) {
            $data['pagination'] = $this->getPaginationData($this->collection);
        }
        return $data;
    }
}
