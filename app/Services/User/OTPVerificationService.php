<?php

namespace App\Services\User;

use App\DTOs\Common\AbstractDTO;
use App\Repositories\Interfaces\UserVerificationRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class OTPVerificationService
{
    protected AbstractDTO $dto;
    public $userVerificationRepository;
    protected ?string $token;
    protected ?Model $user_verification;

    public function __construct(UserVerificationRepositoryInterface $userVerificationRepository)
    {
        $this->userVerificationRepository = $userVerificationRepository;
    }

    public function execute(): void
    {
        try {
            $this->user_verification = $this->userVerificationRepository->verifyOTP($this->dto);
        } catch (\ErrorException  $th) {
            throw $th;
        }
    }

    public function setDTO(AbstractDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function getUserVerification(): ?Model
    {
        return $this->user_verification;
    }
}
