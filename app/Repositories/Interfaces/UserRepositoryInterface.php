<?php

namespace App\Repositories\Interfaces;

use App\DTOs\Common\AbstractDTO;
use App\DTOs\Host\Auth\LoginHostDTO;
use App\DTOs\Host\Auth\StoreHostDTO;
use App\DTOs\Host\Profile\UpdateBankInformationDTO;
use App\DTOs\User\Auth\CompleteSocialUserDTO;
use App\DTOs\User\Auth\LoginUserDTO;
use App\DTOs\User\Auth\SocialLoginUserDTO;
use App\DTOs\User\Auth\StoreUserDTO;
use App\DTOs\User\Auth\V2\CompleteUserDTO;
use App\DTOs\User\Profile\UpdatePasswordDTO;
use App\DTOs\User\Profile\UpdateProfileDTO;
use Illuminate\Database\Eloquent\Model;

interface UserRepositoryInterface extends RepositoryInterface
{
    public function store(StoreUserDTO $dto): ?Model;
    public function getUserByPhone(string $phone): ?Model;
    public function getUserByPhoneAndCode(string $userPhone): ?Model;
    public function login(LoginUserDTO|LoginHostDTO $dto): ?Model;
    public function loginHost(LoginHostDTO $dto): ?Model;
    public function setPassword(AbstractDTO $dto): ?bool;
    public function getUserById(?string $id): ?Model;
    public function updateProfile(?string $id, ?UpdateProfileDTO $dto): ?Model;
    public function updateHostProfile(?string $id, ?\App\DTOs\Host\Profile\UpdateProfileDTO $dto): ?Model;
    public function getAuthUserId(): ?string;
    public function updatePassword(UpdatePasswordDTO $dto): ?bool;
    public function updatePhone(?string $id, ?string $phone);
    public function updateTempPhone(?string $id, ?string $phone);
    public function getUserByEmail(?string $email): ?Model;
    public function updateEmail(?string $id, ?string $email): ?Model;
    public function activateEmail(?string $id): ?Model;
    public function checkPasswordMatch(?string $password,?string $id): ?bool;
    public function activatePhone(?string $id): ?Model;
    public function deleteUser(?string $id): ?bool;

    public function getSocialUser(string $id, string $socialType): ?Model;
    public function addSocialUser(SocialLoginUserDTO $dto): ?Model;

    public function emailAlreadyExistsInSocialRegister(string $id, string $email) : bool;
    public function completeSocialProfile(CompleteSocialUserDTO $dto): ?Model;
    public function completeProfile(CompleteUserDTO $dto): ?Model;

    public function updateBankInformation(UpdateBankInformationDTO $DTO);

    public function storeHost(StoreHostDTO $dto): ?Model;
}
