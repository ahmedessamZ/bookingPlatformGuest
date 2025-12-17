<?php

namespace App\Repositories\Interfaces;

interface SeoRepositoryInterface extends RepositoryInterface
{
    public function getSeoData(int $type);
}
