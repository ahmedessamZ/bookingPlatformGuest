<?php

namespace App\Services\Notification;

use App\DTOs\User\Notification\UpdateGeneralConfigurationsDto;

use App\Repositories\Interfaces\NotificationRepositoryInterface;
use App\DTOs\Common\AbstractDTO;
use Exception;

class GetNotificationListService
{
    private $dto;

    private NotificationRepositoryInterface $notificationRepository;

    public function __construct(NotificationRepositoryInterface $notificationRepository)
    {
        $this->notificationRepository = $notificationRepository;
    }



    final public function execute()
    {

        return $this->notificationRepository->getNotification($this->dto);
    }


    public function setDto(AbstractDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }
}
