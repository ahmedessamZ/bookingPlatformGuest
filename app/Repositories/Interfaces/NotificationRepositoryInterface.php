<?php

namespace App\Repositories\Interfaces;

use App\DTOs\Common\AbstractDTO;
use App\Repositories\Interfaces\RepositoryInterface;


interface NotificationRepositoryInterface extends RepositoryInterface
{
    public function getNotification(AbstractDTO $dto);
    public function markAllUserNotificationAsRead(string $userId);
}
