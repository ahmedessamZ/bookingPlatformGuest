<?php

namespace App\Services\Experience;


use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use App\DTOs\Common\AbstractDTO;
use App\Filters\Filters;

class GetSuggestedExperiencesService
{
    private AbstractDTO $dto;
    private ExperienceRepositoryInterface $experienceRepository;
    private string $experience_id;

    public function __construct(ExperienceRepositoryInterface $experienceRepository)
    {
        $this->experienceRepository = $experienceRepository;
    }


    /**
     * @param string $experience_id
     * @return self
     */
    public function setExperienceId(string $experience_id): self
    {
        $this->experience_id = $experience_id;
        return $this;
    }


    public function execute()
    {
        return $this->experienceRepository->findSimilarExperiences($this->experience_id);
    }

}
