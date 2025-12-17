<?php

namespace App\Services\User;

use App\DTOs\User\Profile\HostLanguageDTO;
use App\Repositories\Interfaces\HostLanguageRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UpdateOrStoreHostLanguageService
{
    protected ?string $user_id;
    protected ?int $level;
    public HostLanguageRepositoryInterface $hostLanguageRepository;
    public function __construct(HostLanguageRepositoryInterface $hostLanguageRepository)
    {
        $this->hostLanguageRepository = $hostLanguageRepository;
    }

    public function execute(): void
    {
        try {
             $this->hostLanguageRepository->updateOrCreate($this->user_id,$this->level);
        } catch (\Exception $th) {
            throw $th;
        }
    }

    public function setLevel(int $level): self
    {
        $this->level = $level;
        return $this;
    }

    public function setUserId(string $id): self
    {
        $this->user_id = $id;
        return $this;
    }

}
