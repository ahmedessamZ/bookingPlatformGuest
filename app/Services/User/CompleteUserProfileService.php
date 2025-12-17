<?php

namespace App\Services\User;

use App\DTOs\User\Auth\CompleteSocialUserDTO;
use App\DTOs\User\Auth\CreateVerificationDTO;
use App\DTOs\User\Auth\V2\CompleteUserDTO;
use App\Enum\UserVerificationActions;
use App\Enum\UserVerificationTypes;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class CompleteUserProfileService
{
    private CompleteUserDTO $dto;
    private ?Model $user;

    public function __construct(
        private UserRepositoryInterface $userRepository,
    )
    {
    }

    public function setDTO(CompleteUserDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function execute(): self
    {
        $this->user = $this->userRepository->completeProfile($this->dto);
        return $this;
    }

    public function getUser()
    {
        return $this->user;
    }
}
