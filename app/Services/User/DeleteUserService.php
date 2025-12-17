<?php

namespace App\Services\User;

use App\Repositories\Interfaces\UserRepositoryInterface;

class DeleteUserService
{
    public UserRepositoryInterface $userRepository;
    protected ?string $id;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function execute(): void
    {
        try {
           $this->userRepository->deleteUser($this->id);
        } catch (\Exception $exception) {
            throw $exception;
        }
    }

    public function setId(?string $id): self{
        $this->id = $id;
        return $this;
    }
}
