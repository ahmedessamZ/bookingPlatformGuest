<?php

namespace App\Services\Experience;

use App\DTOs\Host\Experience\StepOne\UpdateExperienceStepOneDto;
use App\Enum\ActivationType;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use Illuminate\Support\Facades\DB;

class UpdateExperienceStepOneService
{
    private UpdateExperienceStepOneDto $dto;
    private ExperienceRepositoryInterface $experienceRepository;
    private string $experience_id;

    public function __construct(ExperienceRepositoryInterface $experienceRepository)
    {
        $this->experienceRepository = $experienceRepository;
    }

    public function setDTO(UpdateExperienceStepOneDto $dto): self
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
     * @throws \Exception
     */
    public function execute()
    {
        try {
            DB::beginTransaction();
            $experience = $this->experienceRepository->findWithDrafts($this->experience_id);
            $originalData = $experience->getOriginal();
            $this->experienceRepository->update($this->experience_id,[
                'title_ar' => $this->dto->getTitleAr(),
                'title_en' => $this->dto->getTitleEn(),
                'slug_ar' => $this->dto->getSlugAr(),
                'slug_en' => $this->dto->getSlugEn(),
                'category' => $this->dto->getUnitType(),
                'guest_space_title' => $this->dto->getViewType(),
                'current_step' => $this->dto->getCurrentStep(),
            ]);
            $updatedData = $experience->refresh();
            if (hasDataChanged($originalData, $updatedData->getOriginal()) && $experience->status != ActivationType::DRAFT->value) {
                $experience->status = ActivationType::INACTIVE->value;
                $experience->save();
            }

            $this->experienceRepository->syncCategories($experience, $this->dto->getCategoryIds());

            DB::commit();
            return $experience;
        }catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
