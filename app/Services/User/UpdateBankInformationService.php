<?php

namespace App\Services\User;

use App\DTOs\Host\Profile\UpdateBankInformationDTO;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UpdateBankInformationService
{
    private UpdateBankInformationDTO $dto;

    public function __construct(
        private UserRepositoryInterface $userRepository,
    )
    {
    }

    public function execute()
    {
        $this->userRepository->updateBankInformation($this->dto);
    }

    public function setDTO(UpdateBankInformationDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }
}
