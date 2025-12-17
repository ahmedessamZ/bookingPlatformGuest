<?php

namespace App\Repositories\Interfaces;

use App\DTOs\User\B2b\StoreB2bRequestDTO;
use App\Models\B2bExperience;
use App\Models\B2bRequest;

interface B2bRepositoryInterface extends RepositoryInterface
{
    public function list();

    public function store(StoreB2bRequestDTO $dto): B2bRequest;

    public function getByType(int $type);

    public function getBySlug(string $slug): ?B2bExperience;
}
