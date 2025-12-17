<?php

namespace App\DTOs\User\Auth\V2;

use App\DTOs\Common\AbstractDTO;

class LoginUserDTO extends AbstractDTO
{
    protected ?string $phone;
    protected ?string $email;
    protected string $code;

    protected function map(array $data): bool
    {
        $this->phone = getIfSet($data,'phone');
        $this->email = getIfSet($data,'email');
        return true;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getNumber(): string
    {
        return explode('-', $this->phone)[0];
    }

    public function getCountryCode() : string
    {
        return explode('-', $this->phone)[1];
    }
}
