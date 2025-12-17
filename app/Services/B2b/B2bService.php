<?php

namespace App\Services\B2b;

use App\DTOs\Common\AbstractDTO;
use App\Repositories\Interfaces\B2bRepositoryInterface;
use App\Models\B2bRequest;
use App\DTOs\User\B2b\StoreB2bRequestDTO;

class B2bService
{
    private $b2bRepository;

    public function __construct(B2bRepositoryInterface $b2bRepository)
    {
        $this->b2bRepository = $b2bRepository;
    }

    public function setDto(AbstractDTO $DTO): self
    {
        $this->dto = $DTO;
        return $this;
    }                                                                                   
    
    public function list()
    {
        return $this->b2bRepository->list();
    }

    public function getByType(int $type)
    {
        return $this->b2bRepository->getByType($type);
    }

    public function getBySlug(string $slug)
    {
        return $this->b2bRepository->getBySlug($slug);
    }

    public function store(array $data): B2bRequest
    {
        $dto = new StoreB2bRequestDTO($data);
        return $this->b2bRepository->store($dto);
    }
}
