<?php

namespace App\Repositories;

use App\Models\Seo;
use App\Repositories\Interfaces\SeoRepositoryInterface;

class SeoRepository extends Repository implements SeoRepositoryInterface
{
    public function __construct(Seo $model)
    {
        parent::__construct($model);
    }

    public function getSeoData($type)
    {
        return $this->model->where("type", $type)->first();
    }
}
