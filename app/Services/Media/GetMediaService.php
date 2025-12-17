<?php

namespace App\Services\Media;


use App\Repositories\Interfaces\MediaRepositoryInterface;
use App\DTOs\Common\AbstractDTO;

class GetMediaService
{
    private AbstractDTO $dto;

    private $mediaRepository;

    public function __construct(MediaRepositoryInterface $mediaRepository)
    {
        $this->mediaRepository = $mediaRepository;
    }


    public function setDto(AbstractDTO $DTO): self
    {
        $this->dto = $DTO;
        return $this;
    }

    public function execute()
    {
        return $this->mediaRepository->get($this->dto);
    }
}
