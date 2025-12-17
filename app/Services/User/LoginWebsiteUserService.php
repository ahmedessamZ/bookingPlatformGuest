<?php

namespace App\Services\User;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Contracts\Auth\Authenticatable;

class LoginWebsiteUserService
{
    protected Authenticatable $user;

    public function execute()
    {
        try {
           return  auth()->guard('user')->login($this->user);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function setUser(Authenticatable $user): self
    {
        $this->user = $user;
        return $this;
    }

}
