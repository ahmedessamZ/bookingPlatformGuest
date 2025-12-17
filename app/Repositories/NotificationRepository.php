<?php


namespace App\Repositories;

use App\Models\Notification;
use App\Repositories\Interfaces\NotificationRepositoryInterface;
use App\DTOs\Common\AbstractDTO;


class NotificationRepository extends Repository implements NotificationRepositoryInterface
{
    public function __construct(Notification $model)
    {
        parent::__construct($model);
    }

    public function getNotification(AbstractDTO $dto)
    {
        $notifications = $this->getModel()->where('notifiable_id', $dto->getUserId())->orderByDesc('created_at');
        return $dto->getIsPaginated() ? $notifications->paginate($this->getPaginationLimit($dto->getLimit())) : $notifications->get();
    }

    public function markAllUserNotificationAsRead(string $userId)
    {
        $this->model->where('notifiable_id', $userId)->update(['read_at' => now()]);
    }
}
