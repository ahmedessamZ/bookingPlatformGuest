<?php

namespace App\Services\User;

use App\DTOs\Common\AbstractDTO;
use App\DTOs\User\Profile\SetPasswordDTO;
use App\Repositories\Interfaces\UserRepositoryInterface;

class SetPasswordService
{
    public AbstractDTO $dto;
    public $userRepository;
    protected ?bool $success;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function execute(): void
    {
        try {
            $this->success = $this->userRepository->setPassword($this->dto);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function setDTO(AbstractDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }
}
