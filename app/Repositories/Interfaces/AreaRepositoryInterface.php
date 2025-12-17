<?php

namespace App\Repositories\Interfaces;

interface AreaRepositoryInterface extends RepositoryInterface
{
    /**
     * @param int $app_type
     * @return mixed
     */
    public function get_areas();

    public function get_areas_home();
}
