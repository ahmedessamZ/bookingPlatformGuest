<?php

namespace App\Repositories;

use App\DTOs\Common\AbstractDTO;
use App\Models\Experience;
use App\Models\Rate;
use App\Repositories\Interfaces\ReviewsRepositoryInterface;

class ReviewsRepository extends Repository implements ReviewsRepositoryInterface
{
    public function __construct(Rate $model)
    {
        parent::__construct($model);
    }

    public function getReviews($host, AbstractDTO $dto)
    {
        // Get all experiences owned by this host
        $experienceIds = Experience::where('user_id', $host->id)->pluck('id');

        // Get all reviews for these experiences
        $reviews = $this->model->whereIn('ratable_id', $experienceIds)
            ->where('ratable_type', "Experience")
            ->active()
            ->with(['user', 'experience'])
            ->orderBy('created_at', 'desc')
            ->get();

        return $reviews;
    }
}
