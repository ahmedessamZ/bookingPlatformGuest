<?php

namespace App\Services\User;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class GetUserByPhoneService
{
    public $userRepository;
    protected ?Model $user;
    protected ?string $user_phone;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function execute(): void
    {
        try {
            $this->user = $this->userRepository->getUserByPhoneAndCode($this->user_phone);
            if (!$this->user) {
                throw new \Exception('User not found');
            }
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getUser(): ?Model
    {
        return $this->user;
    }

    public function setUserPhone(?string $user_phone): ?self
    {
        $this->user_phone = $user_phone;
        return $this;
    }
}
