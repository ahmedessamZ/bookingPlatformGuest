<?php

namespace App\Services\User;

use App\DTOs\User\Profile\UpdatePasswordDTO;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UpdatePasswordService
{
    protected UpdatePasswordDTO $dto;
    public $userRepository;
    protected ?bool $success;
    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function execute(): void
    {
        try {
            $this->success = $this->userRepository->updatePassword($this->dto);
        } catch (\Exception $th) {
            throw $th;
        }
    }

    public function setDTO(UpdatePasswordDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function isSuccess(): ?bool
    {
        return $this->success;
    }
}
