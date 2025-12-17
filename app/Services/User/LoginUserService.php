<?php

namespace App\Services\User;

use App\DTOs\Host\Auth\LoginHostDTO;
use App\DTOs\User\Auth\LoginUserDTO;
use App\Enum\UserActivation;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class LoginUserService
{
    protected ?Model $user;
    protected LoginUserDTO|LoginHostDTO|null $dto;
    public $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function execute(): self
    {
        try {
            $this->user = $this->userRepository->login($this->dto);
            return $this;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function setDTO(LoginUserDTO|LoginHostDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function getUser(): ?Model
    {
        return $this->user;
    }

    public function checkUserStatus($user): bool
    {
        return $user->activation == UserActivation::ACTIVE->value;
    }
}
