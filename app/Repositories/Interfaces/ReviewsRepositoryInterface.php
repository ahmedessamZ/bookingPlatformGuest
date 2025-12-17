<?php

namespace App\Repositories\Interfaces;

use App\DTOs\Common\AbstractDTO;


interface ReviewsRepositoryInterface extends RepositoryInterface
{
    public function getReviews($host, AbstractDTO $dto);
}
