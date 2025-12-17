<?php

namespace App\Repositories\Interfaces;


interface AboutUsRepositoryInterface extends RepositoryInterface
{
    /**
     * @param int $app_type
     * @return mixed
     */
    public function getAboutUs();
}
