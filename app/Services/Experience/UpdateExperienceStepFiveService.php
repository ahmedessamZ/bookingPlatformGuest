<?php

namespace App\Services\Experience;

use App\DTOs\Host\Experience\StepFive\UpdateExperienceStepFiveDto;
use App\Enum\ActivationType;
use App\Repositories\Interfaces\ExperienceGalleryRepositoryInterface;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use Exception;
use Illuminate\Support\Facades\DB;
use App\Notifications\Experience\UpdateExperienceNotification;

class UpdateExperienceStepFiveService
{
    private UpdateExperienceStepFiveDto $dto;
    private string $experience_id;
    private ExperienceRepositoryInterface $experienceRepository;
    private ExperienceGalleryRepositoryInterface $experienceGalleryRepository;

    public function __construct(
        ExperienceRepositoryInterface $experienceRepository,
        ExperienceGalleryRepositoryInterface $experienceGalleryRepository
    )
    {
        $this->experienceRepository = $experienceRepository;
        $this->experienceGalleryRepository = $experienceGalleryRepository;
    }

    public function setDTO(UpdateExperienceStepFiveDto $dto): self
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
            
            $this->experienceGalleryRepository->store($experience, $this->dto);

            $this->experienceRepository->update($this->experience_id, [
                'status' => ActivationType::INACTIVE->value,
                'current_step' => $this->dto->getCurrentStep()
            ]);
            
            $originalData = $experience->getOriginal();
            $updatedData = $experience->refresh();
            if (hasDataChanged($originalData, $updatedData->toArray())) {
                // $experience->user->notify(new UpdateExperienceNotification($experience));
            }
            
            DB::commit();
            return $experience;
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }

    }
}
