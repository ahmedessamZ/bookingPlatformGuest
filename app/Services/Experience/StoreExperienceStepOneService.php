<?php

namespace App\Services\Experience;

use App\DTOs\Host\Experience\StepOne\StoreExperienceStepOneDto;
use App\Enum\ActivationType;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use App\Services\User\GetAuthService;
use Illuminate\Support\Facades\DB;

class StoreExperienceStepOneService
{
    private StoreExperienceStepOneDto $dto;
    private ExperienceRepositoryInterface $experienceRepository;

    public function __construct(ExperienceRepositoryInterface $experienceRepository)
    {
        $this->experienceRepository = $experienceRepository;
    }

    public function setDTO(StoreExperienceStepOneDto $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    /**
     * @throws \Exception
     */
    public function execute()
    {
        try {
            DB::beginTransaction();
            $experience =  $this->experienceRepository->create([
                'title_ar' => $this->dto->getTitleAr(),
                'title_en' => $this->dto->getTitleEn(),
                'slug_ar' => $this->dto->getSlugAr(),
                'slug_en' => $this->dto->getSlugEn(),
                'category' => $this->dto->getUnitType(),
                'guest_space_title' => $this->dto->getViewType(),
                'user_id' => (new GetAuthService())->execute()->id,
                'status' => ActivationType::DRAFT->value,
                'current_step' => $this->dto->getCurrentStep(),
            ]);


            $this->experienceRepository->syncCategories($experience, $this->dto->getCategoryIds());
            DB::commit();
            return $experience;
        }catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
