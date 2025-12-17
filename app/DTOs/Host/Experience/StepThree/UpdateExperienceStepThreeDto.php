<?php

namespace App\DTOs\Host\Experience\StepThree;

use App\DTOs\Common\AbstractDTO;
use App\Enum\ExperienceSteps;

class UpdateExperienceStepThreeDto extends AbstractDTO
{
    const CURRENT_STEP = ExperienceSteps::STEP_THREE;
    protected ?string $special_request_en;
    protected ?string $special_request_ar;
    protected bool $all_months;
    protected bool $has_special_months;
    protected array $months;
    protected bool $all_days;
    protected bool $has_special_days;
    protected array $days;
    protected array $services;
    protected array $specific_dates;

    final public function toArray(): array
    {
        return [
            'special_request_en' => $this->special_request_en,
            'special_request_ar' => $this->special_request_ar,
            'all_months' => $this->all_months,
            'has_special_months' => $this->has_special_months,
            'months' => $this->months,
            'all_days' => $this->all_days,
            'has_special_days' => $this->has_special_days,
            'days' => $this->days,
            'services' => $this->services,
        ];
    }

    public function getSpecialRequestEn(): ?string
    {
        return $this->special_request_en;
    }

    public function getSpecialRequestAr(): ?string
    {
        return $this->special_request_ar;
    }

    public function isAllMoths(): bool
    {
        return $this->all_months;
    }

    public function getMonths(): array
    {
        return $this->months;
    }

    public function isAllDays(): bool
    {
        return $this->all_days;
    }


    public function getDays(): array
    {
        return $this->days;
    }

    public function getServices(): array
    {
        return $this->services;
    }

    public function getCurrentStep()
    {
        return self::CURRENT_STEP;
    }

    public function getSpecificDates(): array
    {
        return $this->specific_dates;
    }

    final protected function map(array $data): bool
    {
        $this->special_request_en = $data['special_request_en'] ?? null;
        $this->special_request_ar = $data['special_request_ar'] ?? null;
        $this->all_months = $data['all_months'];
        $this->months = $data['months'];
        $this->all_days = $data['all_days'];
        $this->days = $data['days'];
        $this->services = $data['services']??[];
        $this->specific_dates = $data['specific_dates']??[];

        return true;
    }
}
