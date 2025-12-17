<?php

namespace App\DTOs\User\Auth;

use App\DTOs\Common\AbstractDTO;

class CreateVerificationDTO extends AbstractDTO
{
    protected ?string $action;
    protected ?string $user_id;
    protected ?string $type;

    protected function map(array $data): bool
    {
        $this->action = $data['action'] ?? null;
        $this->user_id = $data['user_id'] ?? null;
        $this->type = $data['type'] ?? null;

        return true;
    }

    public function getAction(): ?string
    {
        return $this->action;
    }

    public function getUserId(): ?string
    {
        return $this->user_id;
    }

    public function getType(): ?string
    {
        return $this->type;
    }
}
