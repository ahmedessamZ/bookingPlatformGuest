<?php


namespace App\Services\Experience;


use App\DTOs\Host\Experience\StepFour\UpdateStepFourDTO;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;

class UpdateExperienceStepFourService
{
    private UpdateStepFourDTO $dto;
    private string $id;

    public function __construct(
        private readonly ExperienceRepositoryInterface $experienceRepository,
    )
    {
    }

    public function setDTO(UpdateStepFourDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function setId(string $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function execute(): void
    {
        $this->experienceRepository->updateStepFour($this->dto, $this->id);
    }

}
