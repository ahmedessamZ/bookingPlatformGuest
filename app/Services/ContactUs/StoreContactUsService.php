<?php

namespace App\Services\ContactUs;

use App\DTOs\Common\AbstractDTO;
use App\DTOs\User\ContactUs\StoreContactUsDTO;
use App\Repositories\Interfaces\ContactUsRepositoryInterface;

class StoreContactUsService
{
    protected AbstractDTO $dto;
    public $contactUsRepository;

    public function __construct(ContactUsRepositoryInterface $contactUsRepository)
    {
        $this->contactUsRepository = $contactUsRepository;
    }

    function execute(): void
    {
        try {
            $this->contactUsRepository->store($this->dto);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function setDTO(AbstractDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }
}
