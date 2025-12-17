<?php

namespace App\Services\User;

use App\DTOs\User\Auth\CompleteSocialUserDTO;
use App\DTOs\User\Auth\CreateVerificationDTO;
use App\Enum\UserVerificationActions;
use App\Enum\UserVerificationTypes;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class SocialMediaCompleteUserService
{
    private CompleteSocialUserDTO $dto;
    private ?Model $user;
    private $userRepository;

    private $verificationToken;

    public function __construct(
        UserRepositoryInterface $userRepository,
        CreateVerificationService $createVerificationService
    )
    {
        $this->userRepository = $userRepository;
        $this->createVerificationService = $createVerificationService;
    }

    public function setDTO(CompleteSocialUserDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function execute(): self
    {
        try {
            \DB::beginTransaction();
            $this->user = $this->userRepository->completeSocialProfile($this->dto);
            $verificationDTO = new CreateVerificationDTO([
                'user_id' => $this->user->id,
                'type' => UserVerificationTypes::PHONE->value,
                'action' => UserVerificationActions::REGISTER->value
            ]);
            $this->createVerificationService->setDTO($verificationDTO)->execute();
            $this->verificationToken = $this->createVerificationService->getToken();
            \DB::commit();
        }catch (\Exception $exception) {
            \DB::rollBack();
            $this->verificationToken = null;
            $this->user = null;
            Log::error($exception->getMessage(), $exception->getTrace());
        }

        return $this;
    }

    public function getUser()
    {
        return $this->user;
    }

    public function geVerificationToken()
    {
        return $this->verificationToken;
    }
}
