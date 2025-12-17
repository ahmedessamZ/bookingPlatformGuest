<?php

namespace App\Repositories\Interfaces;

use App\DTOs\Common\AbstractDTO;
use App\DTOs\User\Notification\UpdateFcmTokenDto;



interface NotificationTokenRepositoryInterface
{
    /**
     * @param UpdateFcmTokenDto $dto
     * @return void
     */
    public function updateOrCreate(AbstractDTO $dto): void;
}
