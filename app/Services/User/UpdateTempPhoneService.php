<?php

namespace App\Services\User;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Exception;

class UpdateTempPhoneService
{
    protected ?string $phone;
    public $userRepository;
    protected ?string $id;

    public function __construct(
        UserRepositoryInterface $userRepository
    ) {
        $this->userRepository = $userRepository;
    }

    public function execute(): void
    {
        try {
            $user = $this->userRepository->getUserByPhone($this->phone);
            if ($user) {
                throw new Exception(__('Phone already taken'));
            }
            $this->userRepository->updateTempPhone($this->id, $this->phone);
        } catch (\Exception $th) {
            throw $th;
        }
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;
        return $this;
    }

    public function setId(?string $id): self
    {
        $this->id = $id;
        return $this;
    }
}
