<?php

namespace App\Repositories\Interfaces;

use App\DTOs\Common\AbstractDTO;


interface testimonialRepositoryInterface extends RepositoryInterface
{
    public function get(AbstractDTO $dto);
}
