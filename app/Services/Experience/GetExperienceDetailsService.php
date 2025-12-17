<?php

namespace App\Services\Experience;

use App\Models\Experience;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;

class GetExperienceDetailsService
{
    private ?string $id;
    private ?Experience $experience;

    public function __construct(private ExperienceRepositoryInterface $experienceRepository)
    {
    }

    /**
     * @param string id
     */
    public function setId(string $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function execute(): void
    {
        $this->experience = $this->experienceRepository->getExperienceDetails($this->id);
    }

    public function getExperience(): Experience
    {
        return $this->experience;
    }
}
