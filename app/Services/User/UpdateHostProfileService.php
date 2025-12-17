<?php

namespace App\Services\User;

use App\DTOs\Host\Profile\UpdateProfileDTO;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class UpdateHostProfileService
{
    protected UpdateProfileDTO $dto;
    public $userRepository;
    protected ?Model $user;
    protected ?string $id;
    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function execute(): void
    {
        try {
            $this->user = $this->userRepository->updateHostProfile($this->id, $this->dto);
        } catch (\Exception $th) {
            throw $th;
        }
    }

    public function setDTO(UpdateProfileDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function getUser(): ?Model
    {
        return $this->user;
    }

    public function setId(?string $id): self
    {
        $this->id = $id;
        return $this;
    }
}
