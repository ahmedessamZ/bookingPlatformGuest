<?php

namespace App\Services\User;

use Illuminate\Database\Eloquent\Model;

class IssueTokenService
{
    protected ?string $token;
    protected ?Model $user;

    public function execute(): void
    {
        try {
            $this->token = $this->user->createToken('api')->plainTextToken;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function setUser(Model $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function getToken(): ?string
    {

        return $this->token;
    }
}
