<?php

namespace App\Repositories;

use App\Models\Media;
use App\Repositories\Interfaces\MediaRepositoryInterface;

class MediaRepository extends Repository implements MediaRepositoryInterface
{

    public function __construct(Media $model)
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
