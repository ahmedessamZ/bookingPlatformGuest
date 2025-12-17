<?php

namespace App\Repositories;

use App\Models\City;
use App\Repositories\Interfaces\CityRepositoryInterface;

class CityRepository extends Repository implements CityRepositoryInterface
{
    public function __construct(City $model)
    {
        parent::__construct($model);
    }

    public function get_cities()
    {
       $cities = $this->getModel()->select('name_'.\LaravelLocalization::getCurrentLocale().' as name', 'id')->Active()->get();

       return $cities;
    }

    public function get_cities_home()
    {
        $city = City::Active()->whereHas('areas', function($query){
            $query->Active()->whereHas('experiences',function($query){
                $query->Active();
            });
        })->get();

        return $city;
    }


    public function all()
    {
        return City::Active()->get();
    }

    public function allWithExperiences()
    {
        return City::Active()->whereHas('experiences', function($query){
            $query->Active()->whereNull('deleted_at')->where('is_day_use_enabled', 1);
        })->get();
    }

        public function allWithStays()
    {
        return City::Active()->whereHas('experiences', function($query){
            $query->Active()->whereNull('deleted_at')->where('is_full_day_enabled', 1);
        })->get();
    }
}
