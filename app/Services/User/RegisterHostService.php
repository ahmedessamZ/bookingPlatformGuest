<?php

namespace App\Services\User;

use App\DTOs\Host\Auth\StoreHostDTO;
use App\DTOs\User\Auth\StoreUserDTO;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class RegisterHostService
{
    public StoreHostDTO $dto;
    public UserRepositoryInterface $userRepository;
    protected ?Model $user;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function execute(): void
    {
        try {
            $this->user = $this->userRepository->storeHost($this->dto);
        } catch (Throwable $th) {
            throw $th;
        }
    }

    public function setDTO(StoreHostDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function getUser(): Model
    {
        return $this->user;
    }
}
