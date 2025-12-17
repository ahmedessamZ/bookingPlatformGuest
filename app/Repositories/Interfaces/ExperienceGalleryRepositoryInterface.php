<?php

namespace App\Repositories\Interfaces;

use App\DTOs\Host\Experience\StepFive\UpdateExperienceStepFiveDto;

interface ExperienceGalleryRepositoryInterface extends RepositoryInterface
{
    public function store($experience, UpdateExperienceStepFiveDto $dto);
}
