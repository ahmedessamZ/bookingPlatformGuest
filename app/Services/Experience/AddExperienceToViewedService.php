<?php

namespace App\Services\Experience;


use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use App\DTOs\Common\AbstractDTO;

class AddExperienceToViewedService
{
    private string $experience_id;
    private ExperienceRepositoryInterface $experienceRepository;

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
        $this->experienceRepository->addExperienceViewed($this->experience_id);
    }

}
