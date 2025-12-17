<?php

namespace App\Services\Experience;


use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use App\DTOs\Common\AbstractDTO;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ShowExperienceService
{
    private AbstractDTO $dto;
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


    public function setDto(AbstractDTO $DTO): self
    {
        $this->dto = $DTO;
        return $this;
    }

    public function execute()
    {
        $experience = $this->experienceRepository->findExperience($this->dto, $this->experience_id);

        if (!$experience) throw new NotFoundHttpException('Experience Not found');

        return $experience;
    }

}
