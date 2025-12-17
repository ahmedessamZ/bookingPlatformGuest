<?php

namespace App\DTOs\User\Notification;

use App\DTOs\Common\AbstractDTO;

class ListNotificationsDTO extends AbstractDTO
{

    private string $userId;

    /**
     * @return array
     */
    final public function toArray(): array
    {
        return [
            'paginated' => $this->paginated,
            'userId' => $this->userId,
        ];
    }

    /**
     * @return string
     */
    public function getUserId(): string
    {
        return $this->userId;
    }

    final protected function map(array $data): bool
    {
        $this->userId = $data['userId'];
        return true;
    }

}
