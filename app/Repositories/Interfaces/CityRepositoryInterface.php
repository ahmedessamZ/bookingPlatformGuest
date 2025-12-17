<?php

namespace App\Repositories\Interfaces;

interface CityRepositoryInterface extends RepositoryInterface
{
    /**
     * @param int $app_type
     * @return mixed
     */
    public function get_cities();

    public function get_cities_home();

    public function all();

    public function allWithExperiences();
    
    public function allWithStays();
}
