<?php

namespace App\Repositories;

use App\Models\Area;
use App\Repositories\Interfaces\AreaRepositoryInterface;

class AreaRepository extends Repository implements AreaRepositoryInterface
{
    public function __construct(Area $model)
    {
        parent::__construct($model);
    }

    public function get_areas()
    {
        return $this->model->Active()->whereHas('city', function($query){
            $query->Active();
        })->get();
    }

    public function get_areas_home()
    {
        $area = Area::Active()->whereHas('city' , function ($query) {
            $query->Active();
        })->whereHas('experiences',function($query){
            $query->Active();
        })->get();

        return $area;
    }
}
