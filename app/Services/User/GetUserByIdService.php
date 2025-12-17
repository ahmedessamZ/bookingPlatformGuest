<?php

namespace App\Services\User;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class GetUserByIdService
{
    public $userRepository;
    protected ?Model $user;
    protected ?string $user_id;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function execute(): void
    {
        try {
            $this->user = $this->userRepository->getUserById($this->user_id);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getUser(): ?Model
    {
        return $this->user;
    }

    public function setUserId(?string $user_id): ?self
    {
        $this->user_id = $user_id;
        return $this;
    }
}
