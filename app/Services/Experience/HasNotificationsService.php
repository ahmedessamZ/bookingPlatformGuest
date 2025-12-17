<?php

namespace App\Services\Experience;


use App\Services\User\GetAuthService;

class HasNotificationsService
{

    private $authService;

    public function __construct(GetAuthService $authService)
    {
        $this->authService = $authService;
    }


    public function execute()
    {

        $user = auth('api')->check() ? $this->authService->execute() : null;
        $hasNotification = false;

        if ($user) {
            $hasNotification = (bool)$user->notifications()->unread()->count();
        }
        return $hasNotification;
    }

}
