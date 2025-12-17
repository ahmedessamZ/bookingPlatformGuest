<?php

namespace App\Repositories;


use App\Models\Currency;
use App\Repositories\Interfaces\CurrencyRepositoryInterface;

class CurrencyRepository  extends Repository implements CurrencyRepositoryInterface
{
    public function __construct(Currency $model)
    {
        parent::__construct($model);
    }

    public function all(): ?\Illuminate\Database\Eloquent\Collection
    {
        return $this->model->select(['id', 'name_en', 'name_ar', 'code'])->active()->get();
    }
}
