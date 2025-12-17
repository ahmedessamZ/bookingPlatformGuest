<?php

namespace App\Services\User;

use App\DTOs\User\Auth\CreateVerificationDTO;
use App\Repositories\Interfaces\UserVerificationRepositoryInterface;
use App\DTOs\Common\AbstractDTO;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpFoundation\Response;

class GetVerificationTokenService
{
    protected ?string $token;
    protected ?AbstractDTO $dto;
    protected  $user;
    protected ?array $action;
    protected  $type;
    public UserVerificationRepositoryInterface $userVerificationRepository;

    public function __construct(UserVerificationRepositoryInterface $userVerificationRepository)
    {
        $this->userVerificationRepository = $userVerificationRepository;
    }

    /**
     * @throws \Throwable
     */
    public function execute(): self
    {
        try {
            $this->token = $this->userVerificationRepository->getTokenByUser($this->user, $this->action, $this->type);
            if (!$this->token){
                throw new \Exception('token not found', Response::HTTP_BAD_REQUEST);
            }
        } catch (\Throwable $th) {
            throw $th;
        }
        return $this;
    }

    /**
     * @param mixed $user
     */
    public function setUser($user): self
    {
        $this->user = $user;
        return $this;
    }

    /**
     * @param mixed $action
     */
    public function setActions(?array $action): self
    {
        $this->action = $action;
        return $this;
    }

    /**
     * @param mixed $type
     */
    public function setType($type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

}
