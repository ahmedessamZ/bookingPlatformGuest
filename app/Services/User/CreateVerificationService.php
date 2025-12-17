<?php

namespace App\Services\User;

use App\DTOs\Common\AbstractDTO;
use App\DTOs\User\Auth\CreateVerificationDTO;
use App\Repositories\Interfaces\UserVerificationRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class CreateVerificationService
{
    protected ?Model $userVerification;
    protected ?AbstractDTO $dto;
    public UserVerificationRepositoryInterface $userVerificationRepository;

    public function __construct(UserVerificationRepositoryInterface $userVerificationRepository)
    {
        $this->userVerificationRepository = $userVerificationRepository;
    }

    public function execute(): void
    {
        try {
            $this->userVerificationRepository->deleteUserVerification($this->dto);

            $this->userVerification = $this->userVerificationRepository->createUserVerification($this->dto);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function setDTO(?AbstractDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function getToken(): ?string
    {
        return $this->userVerification->token;
    }

    public function getOTP(): ?int
    {
        return $this->userVerification->otp;
    }
}
