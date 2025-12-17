<?php

namespace App\DTOs\User\Auth;

use App\DTOs\Common\AbstractDTO;

class SocialLoginUserDTO extends AbstractDTO
{
    protected string $social_id;
    protected ?string $email;
    protected string $social_type;

    protected function map(array $data): bool
    {
        $this->social_id = $data["social_id"];
        $this->email = $data["email"] ?? null;
        $this->social_type = $data["social_type"];
        return true;
    }

    public function getSocialId(): string
    {
        return $this->social_id;
    }
    public function getEmail(): ?string
    {
        return $this->email;
    }
    public function getSocialType(): string
    {
        return $this->social_type;
    }
}
