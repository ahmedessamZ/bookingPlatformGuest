<?php

namespace App\DTOs\Host\Notification;

use App\DTOs\Common\AbstractDTO;

class UpdateFcmTokenDto extends AbstractDTO
{
    private $fcmToken;
    private $userId;
    private $platform;

    /**
     * @return string
     */
    public function getFcmToken(): string
    {
        return $this->fcmToken;
    }

    /**
     * @return string
     */
    public function getUserId(): string
    {
        return $this->userId;
    }

    /**
     * @return string
     */
    public function getPlatform(): string
    {
        return $this->platform;
    }

    final protected function map(array $data): bool
    {
        $this->fcmToken = $data['device_token'] ?? null;
        $this->userId = $data['userId'] ?? null;
        $this->platform = $data['platform'] ?? null;
        return true;
    }

    final public function toArray(): array
    {
        return [
            'fcm_token' => $this->fcmToken,
            'userId' => $this->userId,
            'platform' => $this->platform,
        ];
    }
}
