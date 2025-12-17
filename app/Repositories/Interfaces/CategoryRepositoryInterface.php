<?php

namespace App\Repositories\Interfaces;

use App\DTOs\Common\AbstractDTO;


interface CategoryRepositoryInterface extends RepositoryInterface
{
    public function get(AbstractDTO $dto);
    public function getHasExperience(AbstractDTO $dto);
}
