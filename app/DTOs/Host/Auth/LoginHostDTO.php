<?php

namespace App\DTOs\Host\Auth;

use App\DTOs\Common\AbstractDTO;

class LoginHostDTO extends AbstractDTO
{
    protected ?string $password;
    protected ?array $phone;
    protected ?string $code;
    protected ?string $number;
    protected ?string $email;

    protected function map(array $data): bool
    {
        $this->phone = ($data['phone'] ?? null) ? explode('-', $data['phone']) : [];
        $this->password = getIfSet($data,'password');
        $this->email = getIfSet($data, "email");
        return true;
    }

    public function getNumber(): ?string
    {
        $this->number = $this->phone[1] ?? null;
        return $this->number;
    }

    public function getCountryCode()
    {
        $this->code = $this->phone[0] ?? null;
        return $this->code;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }
}
