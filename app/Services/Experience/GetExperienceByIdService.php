<?php

namespace App\Services\Experience;

use App\Repositories\Interfaces\ExperienceRepositoryInterface;

class GetExperienceByIdService
{
    private $experience_id = null;
    private $experience_unique_id = null;

    private ExperienceRepositoryInterface $experienceRepository;

    public function __construct(ExperienceRepositoryInterface $experienceRepository)
    {
        $this->experienceRepository = $experienceRepository;
    }

    /**
     * @param string $experience_id
     * @return GetExperienceByIdService
     */
    public function setExperienceId(string $experience_id): self
    {
        $this->experience_id = $experience_id;
        return $this;
    }

    /**
     * @param int $experience_unique_id
     * @return GetExperienceByIdService
     */
    public function setExperienceUniqueId($experience_unique_id): self
    {
        $this->experience_unique_id = $experience_unique_id;
        return $this;
    }


    public function execute()
    {
        return $this->experience_unique_id ?
            $this->experienceRepository->findByUniqueIdWithRate($this->experience_unique_id) :
            $this->experienceRepository->findWithRate($this->experience_id);
    }
}
