<?php

namespace App\Services\Experience;

use App\DTOs\Host\Experience\StepThree\UpdateExperienceStepThreeDto;
use App\Enum\ActivationType;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use Exception;
use Illuminate\Support\Facades\DB;

class UpdateExperienceStepThreeService
{
    private UpdateExperienceStepThreeDto $dto;
    private string $experience_id;
    private ExperienceRepositoryInterface $experienceRepository;

    public function __construct(ExperienceRepositoryInterface $experienceRepository)
    {
        $this->experienceRepository = $experienceRepository;
    }

    public function setDTO(UpdateExperienceStepThreeDto $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function setExperienceId(string $experience_id): self
    {
        $this->experience_id = $experience_id;
        return $this;
    }

    /**
     * @throws Exception
     */
    public function execute()
    {
        try {
            DB::beginTransaction();
            $experience = $this->experienceRepository->findWithDrafts($this->experience_id);
            $originalData = $experience->getOriginal();

            $this->experienceRepository->update($this->experience_id, [
                'special_requests_ar' => $this->dto->getSpecialRequestAr(),
                'special_requests' => $this->dto->getSpecialRequestEn(),
                'all_days' => $this->dto->isAllDays(),
                'which_days' => !empty($this->dto->getDays()) ? implode(",", $this->dto->getDays()) : null,
                'all_months' => $this->dto->isAllMoths(),
                'which_months' => !empty($this->dto->getMonths()) ? implode(",", $this->dto->getMonths()) : null,
                'current_step' => $this->dto->getCurrentStep(),
            ]);

            $updatedData = $experience->refresh();
            if (hasDataChanged($originalData, $updatedData->getOriginal()) && $experience->status != ActivationType::DRAFT->value) {
                $experience->status = ActivationType::INACTIVE->value;
                $experience->save();
            }

            $this->experienceRepository->syncExperienceAmenities($experience, $this->dto->getServices());
            $this->experienceRepository->syncExperienceSpecificDates($experience, $this->dto->getSpecificDates());
            DB::commit();
            return $experience;
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }

    }
}
