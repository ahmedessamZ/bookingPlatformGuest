<?php

namespace App\Services\User;

use App\DTOs\User\Auth\CreateVerificationDTO;
use App\DTOs\User\Auth\StoreUserDTO;
use \App\DTOs\User\Auth\V2\LoginUserDTO;
use App\Enum\UserActivation;
use App\Enum\UserType;
use App\Enum\UserVerificationActions;
use App\Enum\UserVerificationTypes;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\UserVerificationRepositoryInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Model;

class LoginUserV2Service
{
    protected ?Model $user;
    protected LoginUserDTO $dto;
    private string $verificationCode;

    public function __construct(
        private UserRepositoryInterface $userRepository,
        private UserVerificationRepositoryInterface $userVerificationRepository
    )
    {
    }

    public function execute(): self
    {
        $user = $this->userRepository->getUserByCredentials($this->dto);

        if (!$user) {
            //create user
            $storeUserDto = new StoreUserDTO($this->getStoreUserData());
            $user = $this->userRepository->store($storeUserDto);
        }

//        if ($user->userIsRegisteredBySocial()) {
//            throw new AuthenticationException(__('you_must_log_in_using_your_account', ["social_type" => $user->social_type]));
//        }

        //create verification code
        $verificationDTO = new CreateVerificationDTO($this->getVerificationData($user));
        $verification = $this->userVerificationRepository->createUserVerification($verificationDTO);

        $this->user = $user;
        $this->verificationCode = $verification->token;
        return $this;
    }

    public function setDTO(LoginUserDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function getUser() : Model
    {
        return $this->user;
    }

    public function getUserId() : string
    {
        return $this->user->id;
    }

    public function getVerificationCode(): string
    {
        return $this->verificationCode;
    }

    private function getStoreUserData(): array
    {
        $data = [
            "user_type" => UserType::USER->value
        ];

        if($this->dto->getPhone()){
            $data["phone"] = $this->dto->getPhone();
        }

        if($this->dto->getEmail()){
            $data["email"] = $this->dto->getEmail();
        }

        return $data;
    }

    private function getVerificationData($user): array
    {
        $data = [
            'user_id' => $user->id,
            'action' => UserVerificationActions::SEND_OTP->value
        ];
        if($this->dto->getPhone()){
            $data["type"] = UserVerificationTypes::PHONE->value;
        }
        if($this->dto->getEmail()){
            $data["type"] = UserVerificationTypes::EMAIL->value;
        }
        return $data;

    }
}
