<?php

namespace App\Services\User;

use App\Repositories\Interfaces\UserRepositoryInterface;

class UpdateEmailService
{
    protected ?string $email;
    public $userRepository;
    protected ?string $id;

    public function __construct(
        UserRepositoryInterface $userRepository
    ) {
        $this->userRepository = $userRepository;
    }

    public function execute(): void
    {
        try {
            $this->userRepository->updateEmail($this->id, $this->email);
        } catch (\Exception $th) {
            throw $th;
        }
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function setId(?string $id): self
    {
        $this->id = $id;
        return $this;
    }
}
