<?php

namespace App\Services\Notification;

use App\DTOs\Common\AbstractDTO;
use App\DTOs\User\Notification\UpdateGeneralConfigurationsDto;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Exception;

class UpdateUserGeneralConfigurationsService
{

    private $dto;
    private $user_id;
    private UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * @param $user_id
     * @return $this
     */
    public function setUserId($user_id): self
    {
        $this->user_id = $user_id;
        return $this;
    }

    final public function execute(): void
    {
        $this->userRepository->update($this->user_id,$this->dto->toArray());
    }


    public function setDto(AbstractDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }
}
