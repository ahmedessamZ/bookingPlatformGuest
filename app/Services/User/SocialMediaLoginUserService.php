<?php

namespace App\Services\User;

use App\DTOs\User\Auth\SocialLoginUserDTO;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class SocialMediaLoginUserService
{
    private SocialLoginUserDTO $dto;
    private ?Model $user;
    private $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function setDTO(SocialLoginUserDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function execute(): self
    {
        $user = $this->userRepository->getSocialUser($this->dto->getSocialId(), $this->dto->getSocialType());
        if (!$user) {
            //means it first log in
            //create the social user
            $user = $this->userRepository->addSocialUser($this->dto);
        }
        $this->user = $user;
        return $this;
    }

    public function getUser()
    {
        return $this->user;
    }
}
