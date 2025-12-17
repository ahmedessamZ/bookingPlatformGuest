<?php

namespace App\DTOs\Host\Profile;

use App\DTOs\Common\AbstractDTO;

class SetPasswordDTO extends AbstractDTO
{
    protected ?string $password;
    protected ?string $user_id;

    protected function map(array $data): bool
    {
        $this->password = $data['password'] ?? null;
        $this->user_id = $data['user_id'] ?? null;

        return true;
    }

    public  function getPassword(): string
    {
        return $this->password;
    }

    public  function getUserId(): ?string
    {
        return $this->user_id;
    }
}
