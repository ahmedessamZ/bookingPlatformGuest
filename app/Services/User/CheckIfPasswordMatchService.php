<?php

namespace App\Services\User;

use App\Repositories\Interfaces\UserRepositoryInterface;

class CheckIfPasswordMatchService
{
    public UserRepositoryInterface $userRepository;
    protected ?string $password;
    public ?string $user_id;
    public ?string $result;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function execute(): void
    {
        try {
            $this->userRepository->checkPasswordMatch($this->password, $this->user_id);
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function setPassword(?string $password): self
    {
        $this->password = $password;
        return $this;
    }

    public function setId(?string $id): self
    {
        $this->user_id = $id;
        return $this;
    }
}
