<?php

namespace App\Repositories\Interfaces;


interface ConfigurationRepositoryInterface extends RepositoryInterface
{
    /**
     * @return mixed
     */
    public function getAboutData();
    public function getKey(string $key);
}
