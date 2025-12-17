<?php

namespace App\Services\User;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class ActivateEmailService
{
    public UserRepositoryInterface $userRepository;
    protected ?string $id;
    protected ?Model $user;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function execute()
    {
      $this->user = $this->userRepository->activateEmail($this->id);
    }

    public function setId(?string $id): self
    {
        $this->id = $id;
        return $this;
    }

    /**
     * @return Model|null
     */
    public function getUser(): ?Model
    {
        return $this->user;
    }
}
