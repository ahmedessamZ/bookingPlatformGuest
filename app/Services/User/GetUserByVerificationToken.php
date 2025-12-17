<?php

namespace App\Services\User;

use App\Repositories\Interfaces\UserVerificationRepositoryInterface;

class GetUserByVerificationToken
{
    public $userVerificationRepository;
    protected ?string $token;
    protected ?string $user_id;
    protected ?string $type;

    public function __construct(UserVerificationRepositoryInterface $userVerificationRepository)
    {
        $this->userVerificationRepository = $userVerificationRepository;
    }

    public function execute(): void
    {
        try {
            [$this->user_id, $this->type] = $this->userVerificationRepository->getByToken($this->token);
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

    public function getType(): ?string
    {
        return $this->type;
    }
}
