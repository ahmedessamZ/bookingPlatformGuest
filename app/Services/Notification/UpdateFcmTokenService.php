<?php

namespace App\Services\Notification;

use App\DTOs\Common\AbstractDTO;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use App\DTOs\User\Notification\UpdateFcmTokenDto;
use App\Repositories\Interfaces\NotificationTokenRepositoryInterface;
use Exception;

class UpdateFcmTokenService
{

    private $dto;
    private NotificationTokenRepositoryInterface $notificationTokenRepository;

    public function __construct(NotificationTokenRepositoryInterface $notificationTokenRepository)
    {
        $this->notificationTokenRepository = $notificationTokenRepository;
    }


    final public function execute(): void
    {
        try {
            $this->notificationTokenRepository->updateOrCreate($this->dto);
        } catch (Exception $e) {
            throw new Exception(__('fcm token update failed'));
        }
    }


    public function setDto(AbstractDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }
}
