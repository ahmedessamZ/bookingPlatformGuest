<?php

namespace App\DTOs\Host\Experience\StepTwo;

use App\DTOs\Common\AbstractDTO;
use App\Enum\ExperienceSteps;

class UpdateStepTwoDTO extends AbstractDTO
{
    protected ?bool $offer_food;
    protected ?string $menu_ar;
    protected ?string $menu_en;
    protected ?bool $is_stay_enabled;
    protected ?UpdateStepTwoStayDTO $stay;
    protected ?bool $is_experience_enabled;

    protected ?bool $is_group_booking_enabled;
    protected ?UpdateStepTwoExperienceDTO $experience;
    protected function map(array $data): bool
    {
        $this->offer_food = getIfSet($data, "offer_food");
        $this->menu_ar = getIfSet($data, "menu_ar");
        $this->menu_en = getIfSet($data, "menu_en");
        $this->is_stay_enabled = getIfSet($data, "is_stay_enabled");
        $this->stay = $this->is_stay_enabled ? new UpdateStepTwoStayDTO(getIfSet($data, "stay")) : null;
        $this->is_experience_enabled = getIfSet($data, "is_experience_enabled");
        $this->experience = $this->is_experience_enabled ? new UpdateStepTwoExperienceDTO(getIfSet($data, "experience")) : null;
        $experienceData = getIfSet($data, "experience", []);
        $this->is_group_booking_enabled = getIfSet($experienceData, "is_group_booking_enabled", 0);

        return true;
    }

    public function getOfferFood(): ?bool
    {
        return $this->offer_food;
    }

    public function getMenuAr(): ?string
    {
        return $this->menu_ar;
    }

    public function getMenuEn(): ?string
    {
        return $this->menu_en;
    }

    public function getIsStayEnabled(): ?bool
    {
        return $this->is_stay_enabled;
    }

    public function getStay(): ?UpdateStepTwoStayDTO
    {
        return $this->stay;
    }

    public function getIsExperienceEnabled(): ?bool
    {
        return $this->is_experience_enabled;
    }

        public function getIsGroupBookingEnabled(): ?bool
    {
        return $this->is_group_booking_enabled;
    }

    public function getExperience(): ?UpdateStepTwoExperienceDTO
    {
        return $this->experience;
    }

    public function getCurrentStep(): int
    {
        return ExperienceSteps::STEP_TWO->value;
    }

}
