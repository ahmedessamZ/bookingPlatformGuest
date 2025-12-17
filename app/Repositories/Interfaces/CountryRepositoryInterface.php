<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;

interface CountryRepositoryInterface extends RepositoryInterface
{
    public function all(): ?Collection;
}
