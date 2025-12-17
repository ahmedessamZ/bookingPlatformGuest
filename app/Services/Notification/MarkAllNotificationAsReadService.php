<?php

namespace App\Services\Notification;

use App\DTOs\User\Notification\UpdateGeneralConfigurationsDto;
use App\Repositories\Interfaces\NotificationRepositoryInterface;
use Exception;

class MarkAllNotificationAsReadService
{
    private NotificationRepositoryInterface $notificationRepository;
    private string $userId;

    public function __construct(NotificationRepositoryInterface $notificationRepository)
    {
        $this->notificationRepository = $notificationRepository;
    }
    /**
     * @throws Exception
     */
    function execute()
    {
        try {
            $this->notificationRepository->markAllUserNotificationAsRead($this->userId);
        } catch (Exception $exception) {
            throw new $exception;
        }

    }

    /**
     * @param string $userId
     * @return MarkAllNotificationAsReadService
     */
    public function setUserId(string $userId): self
    {
        $this->userId = $userId;
        return $this;
    }
}
