<?php

namespace App\Services\User;

use App\DTOs\User\Auth\StoreUserDTO;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class RegisterUserService
{
    public StoreUserDTO $dto;
    public $userRepository;
    protected ?string $token;
    protected ?Model $user;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function execute(): void
    {
        try {
            $this->user = $this->userRepository->store($this->dto);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function setDTO(StoreUserDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function getUser(): Model
    {
        return $this->user;
    }
}
