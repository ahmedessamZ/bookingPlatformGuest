<?php

namespace App\Services\Experience;


use App\DTOs\Common\AbstractDTO;
use App\Filters\Filters;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;

class GetHostExperiencesService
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
     * @return self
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
        return $this->experienceRepository->getHostExperiences($this->dto, $this->filters);
    }

}
