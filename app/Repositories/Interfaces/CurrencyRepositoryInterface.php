<?php

namespace App\Repositories\Interfaces;

use App\Repositories\Interfaces\RepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

interface CurrencyRepositoryInterface extends RepositoryInterface
{
    public function all(): ?Collection;
}
