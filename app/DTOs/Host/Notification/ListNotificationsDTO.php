<?php

namespace App\DTOs\Host\Notification;

use App\DTOs\Common\AbstractDTO;
use App\Services\User\GetAuthService;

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
        $user = (new GetAuthService())->execute();
        $this->userId = $user->id;
        return true;
    }

}
