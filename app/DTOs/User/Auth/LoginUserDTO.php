<?php

namespace App\DTOs\User\Auth;

use App\DTOs\Common\AbstractDTO;

class LoginUserDTO extends AbstractDTO
{
    protected ?string $password;
    protected ?array $phone;
    protected ?string $code;
    protected ?string $number;

    protected function map(array $data): bool
    {
        $this->phone = $data['phone'] ? explode('-', $data['phone']) : [];
        $this->password = getIfSet($data,'password');
        return true;
    }

    public function getNumber(): string
    {
        return $this->number = $this->phone[1];
    }

    public function getCountryCode()
    {
        return $this->code = $this->phone[0];
    }

    public function getPassword()
    {
        return $this->password;
    }
}
