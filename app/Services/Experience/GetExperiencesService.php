<?php

namespace App\Services\Experience;


use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use App\DTOs\Common\AbstractDTO;
use App\Filters\Filters;

class GetExperiencesService
{
    private AbstractDTO $dto;
    private Filters $filters;
    private ExperienceRepositoryInterface $experienceRepository;

    public function __construct(ExperienceRepositoryInterface $experienceRepository)
    {
        $this->experienceRepository = $experienceRepository;
    }

    /**
     * @param Filters $filters
     * @return GetExperiencesService
     */
    public function setFilters(Filters $filters): self
    {
        $this->filters = $filters;
        return $this;
    }


    public function setDto(AbstractDTO $DTO): self
    {
        $this->dto = $DTO;
        return $this;
    }

    public function execute()
    {
        return $this->experienceRepository->getExperiences($this->dto, $this->filters);
    }

}
