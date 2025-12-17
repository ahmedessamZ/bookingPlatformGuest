<?php

namespace App\DTOs\Host\Auth;

use App\DTOs\Common\AbstractDTO;

class OTPVerificationDTO extends AbstractDTO
{
    protected ?string $token;
    protected ?int $otp;
    protected ?string $password;

    protected function map(array $data): bool
    {
        $this->token = getIfSet($data,'token');
        $this->otp = getIfSet($data,'code');
        $this->password = getIfSet($data,'password');

        return true;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function getOTP(): ?int
    {
        return $this->otp;
    }

    /**
     * @return string|null
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

}
