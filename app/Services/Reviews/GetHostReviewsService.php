<?php

namespace App\Services\Reviews;

use App\DTOs\Common\AbstractDTO;
use App\Repositories\Interfaces\ReviewsRepositoryInterface;
use Illuminate\Contracts\Auth\Authenticatable;

class GetHostReviewsService
{
    private $dto;
    private $host;

    private ReviewsRepositoryInterface $reviewsRepository;

    public function __construct(ReviewsRepositoryInterface $reviewsRepository)
    {
        $this->reviewsRepository = $reviewsRepository;
    }

    final public function execute()
    {
        return $this->reviewsRepository->getReviews($this->host, $this->dto);
    }


    public function setDto(AbstractDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function setHost(?Authenticatable $host)
    {
        $this->host = $host;
        return $this;
    }
}
