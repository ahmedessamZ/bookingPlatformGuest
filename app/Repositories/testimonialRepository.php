<?php

namespace App\Repositories;

use App\Models\Testimonial;
use App\Repositories\Interfaces\testimonialRepositoryInterface;

class testimonialRepository extends Repository implements testimonialRepositoryInterface
{

    public function __construct(Testimonial $model)
    {
        parent::__construct($model);
    }

    /**
     * show the record with the given unique_id
     * @param int $unique_id
     */
    public function get($dto)
    {
        return $this->model->when($dto->getActivation(), function ($query) use ($dto) {
            $query->where('activation', $dto->getActivation());
        })->get();
    }
}
