<?php

namespace App\Repositories;


use App\Models\Country;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use Illuminate\Support\Collection;

class CountryRepository  extends Repository implements CountryRepositoryInterface
{
    public function __construct(Country $model)
    {
        parent::__construct($model);
    }

    public function all(): ?Collection
    {
        return $this->model->select(['id', 'name_en', 'name_ar', 'iso'])->get();
    }
}
