<?php

namespace App\Repositories\Interfaces;

use App\DTOs\Common\AbstractDTO;


interface MediaRepositoryInterface extends RepositoryInterface
{
    public function get(AbstractDTO $dto);
}
