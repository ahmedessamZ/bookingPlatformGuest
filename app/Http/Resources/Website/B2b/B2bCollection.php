<?php

namespace App\Http\Resources\Website\B2b;

use App\Traits\HasPagination;
use Illuminate\Http\Resources\Json\ResourceCollection;

class B2bCollection extends ResourceCollection
{
    use HasPagination;

    private $experiences;
    
    private bool $paginated;
    

    /**
     * Create a new resource instance.
     *
     * @param $experiences
     * @param bool $paginated
     */
    public function __construct($experiences, bool $paginated)
    {
        $this->experiences = $experiences;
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
            'experiences' => B2bResource::collection($this->experiences),
        ];

        if ($this->paginated) {
            $data['pagination'] = $this->getPaginationData($this->experiences);
        }
        
        return $data;
    }
}
