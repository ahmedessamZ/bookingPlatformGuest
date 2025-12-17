<?php


namespace App\Repositories;

use App\DTOs\Host\Experience\StepTwo\UpdateStepTwoDTO;
use App\Enum\ExperienceType;
use App\Models\ExperienceTime;
use App\Repositories\Interfaces\ExperienceTimeRepositoryInterface;

class ExperienceTimeRepository extends Repository implements ExperienceTimeRepositoryInterface
{
    public function __construct(ExperienceTime $model)
    {
        parent::__construct($model);
    }


    public function store(string $experience_id, UpdateStepTwoDTO $dto)
    {
        $this->resetByExperienceId($experience_id);
        if ($dto->getIsStayEnabled()) {
            $this->storeTimes($experience_id, $dto->getStay()->getCheckInOut(), ExperienceType::STAY->value);
        }
        if ($dto->getIsExperienceEnabled()) {
            $this->storeTimes($experience_id, $dto->getExperience()->getCheckInOut(), ExperienceType::EXPERIENCE->value);
        }

        return true;
    }

    public function storeTimes(string $experience_id, array $times, string $type)
    {
        foreach ($times as $time) {
            $this->model->create([
                'experience_id' => $experience_id,
                'type' => $type,
                'check_in' => $time['check_in'],
                'check_out' => $time['check_out']
            ]);
        }
    }

    public function resetByExperienceId(string $experienceId): void
    {
        $this->model->where('experience_id', $experienceId)->delete();
    }
}

