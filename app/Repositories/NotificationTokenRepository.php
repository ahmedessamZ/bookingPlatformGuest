<?php


namespace App\Repositories;

use App\DTOs\Common\AbstractDTO;
use App\DTOs\User\Notification\UpdateFcmTokenDto;
use App\Models\NotificationToken;
use App\Repositories\Interfaces\NotificationTokenRepositoryInterface;



class NotificationTokenRepository implements NotificationTokenRepositoryInterface
{
    /**
     * @param UpdateFcmTokenDto $dto
     * @return void
     */
    public function updateOrCreate(AbstractDTO $dto): void
    {
        NotificationToken::query()->updateOrCreate([
            'platform' => $dto->getPlatform(),
            'user_id' => $dto->getUserId()
        ],
            [
                'fcm_token' => $dto->getFcmToken(),
            ]
        );
    }
}
