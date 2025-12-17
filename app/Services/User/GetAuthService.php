<?php

namespace App\Services\User;

class GetAuthService
{
    public function execute()
    {
        return auth()->guard('api')->user();
    }
}
