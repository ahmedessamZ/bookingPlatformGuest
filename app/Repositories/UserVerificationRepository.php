<?php

namespace App\Repositories;

use App\DTOs\Common\AbstractDTO;
use App\Enum\OtpCode;
use App\Enum\UserVerificationTypes;
use App\Models\UserVerification;
use App\Repositories\Interfaces\UserVerificationRepositoryInterface;
use ErrorException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UserVerificationRepository extends Repository implements UserVerificationRepositoryInterface
{
    public function __construct(UserVerification $model)
    {
        parent::__construct($model);
    }

    public function deleteUserVerification(AbstractDTO $dto): void
    {
        $UserVerificationModel = $this->model->where('user_id', $dto->getUserId())->first();
        if ($UserVerificationModel) {
            $UserVerificationModel->delete();
        }

    }


    public function createUserVerification(AbstractDTO $dto): ?Model
    {
        return $this->model->create([
            'user_id' => $dto->getUserId(),
            'type' => $dto->getType(),
            'otp' => OtpCode::generate($dto->getUserId()),
            'token' => Str::random(60),
            'action' => $dto->getAction()
        ]);
    }

    public function verifyOTP(AbstractDTO $dto): ?Model
    {
        $this->model = $this->model->when($dto->getToken(), function ($query) use ($dto) {
                $query->where('token', $dto->getToken());
            })
            ->when($dto->getOtp(), function ($query) use ($dto) {
                $query ->where('otp', $dto->getOTP());
            })
            ->with('user.country')
            ->latest()->first();

        if ($this->model && $this->model->created_at > now()->subMinutes(5)) {
            $model = $this->model;
            $this->model->delete();
            return $model;
        }
        if ($this->model) {
            $this->model->delete();
        }
        throw new ErrorException(__('invalid code'));

    }

    public function getByToken(?string $token)
    {
        $this->model = $this->model->where('token', $token)
            ->first();

        if (!$this->model) {
            return null;
        }
        $user_id = $this->model->user_id;
        $type = $this->model->type;
        $this->model->delete();
        return [$user_id, $type];
    }

    public function getTokenByUser($user, ?array $actions, $type = UserVerificationTypes::PHONE->value): ?string
    {
        $verification = $user->verificationTokens()->whereIn('action', $actions)->where('type', "phone")->first();

        if (!$verification) {
            return null;
        }
        return $verification->token;
    }
}
