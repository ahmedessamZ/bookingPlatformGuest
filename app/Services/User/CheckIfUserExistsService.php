<?php

namespace App\Services\User;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Model;


class CheckIfUserExistsService
{
    public $userRepository;
    protected ?string $phone;
    protected ?string $email;
    public ?Model $user;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function execute(): void
    {
        try {
            $repositoryInstance = $this->userRepository;
            $this->user = isset($this->phone) ? $repositoryInstance->getUserByPhone($this->phone) : $repositoryInstance->getUserByEmail($this->email);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;
        return $this;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getUser(): ?Model
    {
        return $this->user;
    }
}
