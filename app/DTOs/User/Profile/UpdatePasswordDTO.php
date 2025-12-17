<?php

namespace App\DTOs\User\Profile;

use App\DTOs\Common\AbstractDTO;

class UpdatePasswordDTO extends AbstractDTO
{
    protected ?string $password;
    protected ?string $user_id;
    protected ?string $old_password;

    protected function map(array $data): bool
    {
        $this->password = $data['password'] ?? null;
        $this->old_password = $data['old_password'] ?? null;
        $this->user_id = $data['user_id'] ?? null;

        return true;
    }

    public  function getPassword(): ?string
    {
        return $this->password;
    }

    public  function getOldPassword(): ?string
    {
        return $this->old_password;
    }

    public  function getUserId(): ?string
    {
        return $this->user_id;
    }
}
