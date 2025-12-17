<?php

namespace App\Repositories;

use App\Models\B2bExperience;
use App\DTOs\User\B2b\StoreB2bRequestDTO;
use App\Repositories\Interfaces\B2bRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use App\Models\B2bRequest;

class B2bRepository extends Repository implements B2bRepositoryInterface
{
    private const PAGINATE_LIMIT = 9;

    public function __construct(B2bExperience $model)
    {
        parent::__construct($model);
    }

    /**
     * Get list of active Experiences
     */
    public function list()
    {
        return $this->model->active()->paginate(self::PAGINATE_LIMIT);
    }

    /**
     * Store B2b request
     */
    public function store(StoreB2bRequestDTO $dto): B2bRequest
    {
        return B2bRequest::create([
            'request_type' => $dto->getRequestType(),
            'request_slug' => $dto->getRequestSlug(),
            'full_name' => $dto->getFullName(),
            'email' => $dto->getEmail(),
            'number' => $dto->getNumber(),
            'date' => $dto->getDate(),
            'requirements' => $dto->getRequirements(),
            'status' => false
        ]);
    }

    /**
     * Get cover Experiences post
     */
    public function getByType(int $type)
    {
        return $this->model->active()->type($type)->get();
    }

    public function getBySlug(string $slug): ?B2bExperience
    {
        return $this->model->active()->where('slug', $slug)->firstOrFail();
    }
}
