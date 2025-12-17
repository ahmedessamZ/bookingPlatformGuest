<?php

namespace App\Services\User;

use App\Repositories\Interfaces\UserVerificationRepositoryInterface;

class VerifyTokenService
{
    public $userVerificationRepository;
    protected ?string $token;
    protected ?string $user_id;

    public function __construct(UserVerificationRepositoryInterface $userVerificationRepository)
    {
        $this->userVerificationRepository = $userVerificationRepository;
    }

    public function execute(): void
    {
        try {
            $this->user_id = $this->userVerificationRepository->verifyToken($this->token);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function setToken(?string $token): self
    {
        $this->token = $token;
        return $this;
    }

    public function getUserId(): ?string
    {
        return $this->user_id;
    }
}
