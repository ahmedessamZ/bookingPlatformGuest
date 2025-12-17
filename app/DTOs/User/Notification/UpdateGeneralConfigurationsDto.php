<?php

namespace App\DTOs\User\Notification;

use App\DTOs\Common\AbstractDTO;

class UpdateGeneralConfigurationsDto extends AbstractDTO
{
    private $enable_notifications;

    /**
     * @return mixed
     */
    public function getEnableNotifications()
    {
        return $this->enable_notifications;
    }



    final protected function map(array $data): bool
    {
        $this->enable_notifications = $data['enable_notifications'];

        return true;
    }

    final public function toArray(): array
    {
        return [
            'enable_notifications' => $this->enable_notifications,
        ];
    }
}
