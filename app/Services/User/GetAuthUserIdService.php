<?php

namespace App\Services\User;

use App\Repositories\Interfaces\UserRepositoryInterface;

class GetAuthUserIdService
{
    public $userRepository;
    protected ?string $user_id;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function execute(): void
    {
        try {
            $this->user_id = $this->userRepository->getAuthUserId();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getUserId(): ?string
    {
        return $this->user_id;
    }
}
