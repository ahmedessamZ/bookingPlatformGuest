<?php

namespace App\Repositories;

use App\DTOs\Common\AbstractDTO;
use App\DTOs\Host\Auth\LoginHostDTO;
use App\DTOs\Host\Auth\StoreHostDTO;
use App\DTOs\Host\Profile\UpdateBankInformationDTO;
use App\DTOs\User\Auth\CompleteSocialUserDTO;
use App\DTOs\User\Auth\LoginUserDTO;
use App\DTOs\User\Auth\V2\CompleteUserDTO;
use App\DTOs\User\Profile\SetPasswordDTO;
use App\DTOs\User\Auth\SocialLoginUserDTO;
use App\DTOs\User\Auth\StoreUserDTO;
use App\DTOs\User\Profile\UpdatePasswordDTO;
use App\DTOs\User\Profile\UpdateProfileDTO;
use App\Enum\UserActivation;
use App\Enum\UserMediaType;
use App\Enum\UserType;
use App\Models\BankInformation;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use App\DTOs\User\Auth\V2\LoginUserDTO as LoginUserDTOV2;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class UserRepository extends Repository implements UserRepositoryInterface
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function store(StoreUserDTO $dto): ?Model
    {
        return $this->model->create([
            'first_name' => $dto->getFirstName(),
            'last_name' => $dto->getLastName(),
            'email' => $dto->getEmail(),
            'phone' => $dto->getNumber(),
            'password' => $dto->getPassword(),
            'c_code' => $dto->getCountryCode(),
            'type' => $dto->getGuestType(),
            'gender' => $dto->getGenderId(),
            'country_id' => $dto->getCountryId()
        ]);
    }

    public function getUserByPhone(string $phone): ?Model
    {
        $phone = explode('-', $phone) ?? [];
        return $this->model->where(function ($query) use ($phone) {
                $query->where(function ($query) use ($phone) {
                    $query->where('phone', $phone[1])
                        ->where('c_code', $phone[0]);
                });
        })->first();
    }

    public function getUserByPhoneAndCode(string $userPhone): ?Model
    {
        return $this->model->where(function ($query) use ($userPhone) {
                $query->where(function ($query) use ($userPhone) {
                    $query->whereRaw("CONCAT(c_code, phone) = ?", [$userPhone])
                    ->orWhereRaw("CONCAT('+', c_code, phone) = ?", [$userPhone]);
                });
        })->first();
    }

    public function login(LoginUserDTO|LoginHostDTO $dto): ?Model
    {
        $user = $this->model
            ->where('phone', $dto->getNumber())
            ->where('c_code', $dto->getCountryCode())
            ->with('country')
            ->first();
        if ($user && Hash::check($dto->getPassword(), $user->password)) {
            return $user;
        }
        return null;
    }

    public function loginHost(LoginHostDTO $dto): ?Model
    {
        $user = $this->model
            ->when($dto->getEmail(), function ($query) use ($dto) {
                $query->where("email", $dto->getEmail());
            })
            ->when($dto->getNumber(), function ($query) use ($dto) {
                $query->where('phone', $dto->getNumber())->where('c_code', $dto->getCountryCode());
            })
            ->with('country')
            ->first();
        if ($user && Hash::check($dto->getPassword(), $user->password)) {
            return $user;
        }
        return null;
    }

    public function setPassword(AbstractDTO $dto): ?bool
    {
        $model = $this->model->findOrFail($dto->getUserId());
        $model->password = $dto->getPassword();
        $model->save();
        return true;
    }

    public function getUserById(?string $id): ?Model
    {
        return $this->model->where('id', $id)->with('country')->first();
    }

    public function updateProfile(?string $id, ?UpdateProfileDTO $dto): ?Model
    {
        $this->model = $this->model->find($id);
        $this->model->update([
            'first_name' => $dto->getFirstName(),
            'last_name' => $dto->getLastName(),
            'gender' => $dto->getGenderId(),
            'country_id' => $dto->getCountryId(),
            'city_id' => $dto->getCityId(),
            'about_you' => $dto->getAboutYouEn(),
            'about_you_ar' => $dto->getAboutYouAr(),
        ]);
        try {
            $oldImage = $this->model->getProfilePictureAttribute();
            if ($dto->getImageUrl() && (!$oldImage || $dto->getImageUrl() != $oldImage->getUrl())) {
                $this->model->clearMediaCollection(UserMediaType::PROFILE_PICTURE->value)
                    ->addMediaFromUrl($dto->getImageUrl())->toMediaCollection(UserMediaType::PROFILE_PICTURE->value, 's3');
            }
            if ($dto->getImage()) {
                $this->model->clearMediaCollection(UserMediaType::PROFILE_PICTURE->value)
                    ->addMedia($dto->getImage())
                    ->toMediaCollection(UserMediaType::PROFILE_PICTURE->value, 's3');
            }
        }catch (\Throwable $exception) {
            Log::error($exception->getMessage());
        }
        return $this->model->refresh();
    }

    public function updateHostProfile(?string $id, ?\App\DTOs\Host\Profile\UpdateProfileDTO $dto): ?Model
    {
        $this->model = $this->model->find($id);
        $updateData = [
            'first_name' => $dto->getFirstName(),
            'last_name' => $dto->getLastName(),
        ];
        if ($dto->getAboutEn()) {
            $updateData["about_you"] = $dto->getAboutEn();
        }
        if ($dto->getAboutAr()) {
            $updateData["about_you_ar"] = $dto->getAboutAr();
        }
        if ($dto->getCityId()) {
            $updateData["city_id"] = $dto->getCityId();
        }
        if ($dto->getGenderId()) {
            $updateData["gender"] = $dto->getGenderId();
        }
        $this->model->update($updateData);
        return $this->model->refresh();
    }

    public function getAuthUserId(): ?string
    {
        return auth('api')->user()->id;
    }

    public function updatePassword(UpdatePasswordDTO $dto): ?bool
    {
        $user = $this->model->find($dto->getUserId());

        if ($dto->getOldPassword() && !Hash::check($dto->getOldPassword(), $user->password)) {
            throw new Exception(__('Wrong old password'));
        }
        if (Hash::check($dto->getPassword(), $user->password)) {
            throw new Exception(__('The new password must not be the same as the old password.'));
        }

        $user->update([
            'password' => $dto->getPassword()
        ]);
        return true;
    }

    public function updatePhone(?string $id, ?string $phone)
    {
        $number = explode('-', $phone) ?? [];
        $user = $this->model->find($id);

        if ($user->c_code == $number[0] && $user->phone == $number[1]) {
            throw new Exception(__('Phone already taken'));
        };

        $user->update([
            'c_code' => $number[0],
            'phone' => $number[1],
            'phone_verified_at' => null
        ]);
        return $user;
    }

    public function updateTempPhone(?string $id, ?string $phone)
    {
        $user = $this->model->find($id);
        $user->update([
            'temp_phone' => $phone,
            'phone_verified_at' => null
        ]);
        return $user;
    }

    public function getUserByEmail(?string $email): ?Model
    {
        return $this->model->where('email', $email)->first();
    }

    public function updateEmail(?string $id, ?string $email): ?Model
    {
        $user = $this->model->find($id);

        $user->update([
            'email' => $email,
            'email_verified_at' => null
        ]);
        return $user->refresh();
    }

    public function activateEmail(?string $id): ?Model
    {
        $user = $this->model->find($id);
        if ($user->email_verified_at) {
            throw (new Exception(__('Email already activated')));
        }
        $user->update(['email_verified_at' => Carbon::now()->format('Y-m-d H:i:s')]);
        return $user->refresh();
    }

    public function checkPasswordMatch(?string $password, ?string $id): ?bool
    {
        $user = $this->model->find($id);
        if (Hash::check($password, $user->password)) {
            throw (new Exception());
        }
        return true;

    }

    public function activatePhone(?string $id): ?Model
    {
        $updateData = [
            'phone_verified_at' => Carbon::now()->format('Y-m-d H:i:s')
        ];

        $user = $this->model->find($id);
        $tempPhone = $user->temp_phone ?? null;

        if ($tempPhone) {
            $phone = explode('-', $tempPhone);
            $updateData['c_code'] = $phone[0];
            $updateData['phone'] = $phone[1];
            $updateData['temp_phone'] = null;
        }

        $user->update($updateData);
        return $user->refresh();
    }

    public function deleteUser(?string $id): ?bool
    {
        $user = $this->model->find($id);
        return $user->delete();
    }

    public function addSocialUser(SocialLoginUserDTO $dto): ?Model
    {
        return $this->model->create([
            'email' => $dto->getEmail(),
            'social_id' => $dto->getSocialId(),
            'social_type' => $dto->getSocialType(),
            "email_verified_at" => now(),
        ]);
    }

    public function completeSocialProfile(CompleteSocialUserDTO $dto): ?Model
    {
        $me = $this->model->where("social_id", $dto->getSocialId())
            ->where('social_type', $dto->getSocialType())
            ->first();
        if (!$me) {
            return null;
        }

        $me->update([
            'first_name' => $dto->getFirstName(),
            'last_name' => $dto->getLastName(),
            'gender' => $dto->getGenderId(),
            'country_id' => $dto->getCountryId(),
            'about_you' => $dto->getAboutYouEn(),
            'about_you_ar' => $dto->getAboutYouAr(),
            "phone" => $dto->getNumber(),
            "c_code" => $dto->getCountryCode(),
            'type' => $dto->getUserType(),
        ]);

        return $me->refresh();
    }

    public function completeProfile(CompleteUserDTO $dto): ?Model
    {
        $me = $this->model->find($dto->getUserId());
        $me->update([
            'first_name'    => $dto->getFirstName(),
            'last_name'     => $dto->getLastName(),
            'email'         => $dto->getEmail(),
            'phone'         => $dto->getNumber(),
            "c_code"        => $dto->getCountryCode(),
            'type'          => $dto->getUserType(),
            'gender'        => $dto->getGenderId(),
            'country_id'    => $dto->getCountryId(),
            'about_you'     => $dto->getAboutYouEn(),
            'about_you_ar'  => $dto->getAboutYouAr(),
        ]);
        if ($dto->getImageUrl()) {
            $me->clearMediaCollection(UserMediaType::PROFILE_PICTURE->value)
                ->addMediaFromUrl($dto->getImageUrl())->toMediaCollection(UserMediaType::PROFILE_PICTURE->value, 's3');
        }
        return $me->refresh();
    }

    public function getSocialUser(string $socialId, string $socialType): ?Model
    {
        return $this->model
            ->where('social_id', $socialId)
            ->where('social_type', $socialType)
            ->first();
    }

    public function emailAlreadyExistsInSocialRegister(string $socialId, string $email): bool
    {
        return $this->model
            ->where(function ($q) use ($socialId) {
                $q->where('social_id', "!=", $socialId)->orWhereNull('social_id');
            })
            ->where('email', $email)
            ->exists();
    }

    public function updateBankInformation(UpdateBankInformationDTO $dto)
    {
        return BankInformation::UpdateOrCreate(
            [
                "user_id"   => $dto->getUserId()
            ],
            [
                "holder_name"    => $dto->getHolderName(),
                "bank_name"      => $dto->getBankName(),
                "account_number" => $dto->getAccountNumber(),
                "iban"           => $dto->getIban()
            ]
        );
    }

    public function getUserByCredentials(LoginUserDTOV2 $dto): ?Model
    {
        $user = null;
        if($dto->getPhone()){
            $user = $this->getUserByPhone($dto->getPhone());
        }
        if($dto->getEmail()){
            $user = $this->getUserByEmail($dto->getEmail());
        }

       return $user;
    }

    public function storeHost(StoreHostDTO $dto): ?Model
    {
        return $this->model->create([
            'first_name' => $dto->getFirstName(),
            'last_name' => $dto->getLastName(),
            'email' => $dto->getEmail(),
            'phone' => $dto->getNumber(),
            'password' => $dto->getPassword(),
            'c_code' => $dto->getCountryCode(),
            'type' => UserType::HOST->value,
            'gender' => $dto->getGenderId(),
            'city_id' => $dto->getCityId(),
            'activation' => UserActivation::ACTIVE
        ]);
    }
}
