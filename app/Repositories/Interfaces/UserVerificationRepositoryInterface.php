<?php

namespace App\Repositories\Interfaces;

use App\DTOs\Common\AbstractDTO;
use App\DTOs\User\Auth\CreateVerificationDTO;
use App\DTOs\User\Auth\OTPVerificationDTO;
use Illuminate\Database\Eloquent\Model;

interface UserVerificationRepositoryInterface extends RepositoryInterface
{
    public function createUserVerification(AbstractDTO $dto): ?Model;
    public function verifyOTP(AbstractDTO $dto): ?Model;
    public function getByToken(?string $token);
    public function getTokenByUser( $user, ?array $actions, $type): ?string;
    public function deleteUserVerification(AbstractDTO $dto): void;

}
