<?php

namespace App\Repositories\Interfaces;

use App\DTOs\Host\Experience\StepTwo\UpdateStepTwoDTO;

interface ExperienceTimeRepositoryInterface extends RepositoryInterface
{

    public function store(string $experience_id, UpdateStepTwoDTO $dto);
    public function storeTimes(string $experience_id, array $times, string $type);
    public function resetByExperienceId(string $experienceId) :void;
}
