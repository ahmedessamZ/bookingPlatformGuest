<?php

namespace App\Services\Experience;


use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use App\DTOs\Common\AbstractDTO;

class GetFeaturedExperiencesService
{
    private AbstractDTO $dto;
    private ExperienceRepositoryInterface $experienceRepository;

    public function __construct(ExperienceRepositoryInterface $experienceRepository)
    {
        $this->experienceRepository = $experienceRepository;
    }


    public function setDto(AbstractDTO $DTO): self
    {
        $this->dto = $DTO;
        return $this;
    }

    public function execute()
    {
        return $this->experienceRepository->getFeatured($this->dto);
    }

}
