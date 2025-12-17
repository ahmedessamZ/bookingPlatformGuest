<?php


namespace App\Services\Experience;


use App\DTOs\User\Experience\UpdateExperienceFavouriteDTO;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;

class UpdateExperienceFavouriteService
{
    private UpdateExperienceFavouriteDTO $dto;
    private ExperienceRepositoryInterface $experienceRepository;

    public function __construct(ExperienceRepositoryInterface $experienceRepository)
    {
        $this->experienceRepository = $experienceRepository;
    }


    public function setDTO(UpdateExperienceFavouriteDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function execute()
    {
        return $this->experienceRepository->updateFavourite($this->dto);
    }



}
