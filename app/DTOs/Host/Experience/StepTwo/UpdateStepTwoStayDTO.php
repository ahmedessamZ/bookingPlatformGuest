<?php

namespace App\DTOs\Host\Experience\StepTwo;

use App\DTOs\Common\AbstractDTO;

class UpdateStepTwoStayDTO extends AbstractDTO
{
    protected ?int $max_guest_number;
    protected ?int $min_guest_number;
    protected ?float $price_per_day_before;
    protected ?float $price_per_day_after;
    protected ?bool $has_special_price;
    protected ?float $special_price_before;
    protected ?float $special_price_after;
    protected ?array $special_days;
    protected ?array $check_in_out;
    protected ?string $description_en;
    protected ?string $description_ar;
    protected ?string $permit_number;
    protected ?string $id_number;
    public function getDescriptionEn(): ?string
    {
        return $this->description_en;
    }

    public function getDescriptionAr(): ?string
    {
        return $this->description_ar;
    }

    public function getMaxGuestNumber(): ?int
    {
        return $this->max_guest_number;
    }

    public function getMinGuestNumber(): ?int
    {
        return $this->min_guest_number;
    }

    public function getPricePerDayBefore(): ?float
    {
        return $this->price_per_day_before;
    }

    public function getHasSpecialPrice(): ?bool
    {
        return $this->has_special_price;
    }

    public function getSpecialPriceBefore(): ?float
    {
        return $this->special_price_before;
    }

    public function getSpecialDays(): ?array
    {
        return $this->special_days;
    }

    public function getCheckInOut(): ?array
    {
        return $this->check_in_out;
    }

    public function setPricePerDayAfter(?float $price_per_day_after): void
    {
        $this->price_per_day_after = $price_per_day_after;
    }

    public function getPricePerDayAfter(): ?float
    {
        return $this->price_per_day_after;
    }

    public function getSpecialPriceAfter(): ?float
    {
        return $this->special_price_after;
    }

    public function setSpecialPriceAfter(?float $special_price_after): void
    {
        $this->special_price_after = $special_price_after;
    }

    public function getPermitNumber(): ?string
    {
        return $this->permit_number;
    }

    public function getIdNumber(): ?string
    {
        return $this->id_number;
    }
    protected function map(array $data): bool
    {
        $this->description_en = getIfSet($data, "description_en");
        $this->description_ar = getIfSet($data, "description_ar");
        $this->max_guest_number = getIfSet($data, "max_guest_number");
        $this->min_guest_number = getIfSet($data, "min_guest_number");
        $this->price_per_day_before = getIfSet($data, "price_per_day_before");
        $this->has_special_price = getIfSet($data, "has_special_price");
        $this->special_price_before = getIfSet($data, "special_price_before");
        $this->special_days = getIfSet($data, "special_days");
        $this->check_in_out = getIfSet($data, "check_in_out");
        $this->permit_number = getIfSet($data, "permit_number");
        $this->id_number = getIfSet($data, "id_number");
        return true;
    }
}
