<?php

namespace App\Http\Resources\Api\V1\Guest\Experience;

use App\Traits\HasPagination;
use Illuminate\Http\Resources\Json\ResourceCollection;


class GetFilterLookupCollection extends ResourceCollection
{
    use HasPagination;
    private  $cities;
    private $categories;
    private $max;
    private $min;
    private $number_people;
    private $preferred_time;
    /**
     * Create a new resource instance.
     *
     * @param $cities
     * @param bool $paginated
     */
    public function __construct($categories, $cities, $max, $min, $number_people, $preferred_time)
    {
        $this->cities = $cities;
        $this->categories = $categories;
        $this->max = $max;
        $this->min = $min;
        $this->number_people = $number_people;
        $this->preferred_time = $preferred_time;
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
            "cities" => GetCityResource::collection($this->cities),
            "categories" => GetCategoryResource::collection($this->categories),
            "max_price" => $this->max,
            "min_price" => $this->min,
            'number_people' => GetFilterEnumResource::collection($this->number_people),
            "preferred_time" => GetFilterEnumResource::collection(($this->preferred_time)),
        ];
        return $data;
    }
}
