<?php

namespace App\Services\Booking;

use App\Enum\ExperienceType;
use App\Models\Amenity;
use DateTime;
use App\DTOs\Common\AbstractDTO;
use App\Exceptions\PromoCodeException;
use Illuminate\Database\Eloquent\Model;


class BasePriceCalculatorService
{
    private $basePrice = 0;
    private AbstractDTO $dto;
    private Model $experience;

    public function setDto(AbstractDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function setExperience(Model $experience): self
    {
        $this->experience = $experience;
        return $this;
    }

    /**
     * @throws PromoCodeException
     */
    public function execute(): array
    {
        $this->calculateBasePrice();
        $this->addAmenitiesPrice();

        return [
            'base_price' => $this->basePrice,
        ];

    }

    private function calculateBasePrice()
    {
        $experienceDates = $this->dto->getDates();
        $dynamicPrice = 0;

        if ($this->dto->getType() == ExperienceType::STAY->value) {
            $dynamicPrice = $this->calculateFullDayPrice($experienceDates);
        } elseif ($this->dto->getType() == ExperienceType::EXPERIENCE->value) {
            $dynamicPrice = $this->calculateDayUsePrice($experienceDates);
        }

        $total_guests = $this->dto->getTotalGuestsCount();

        if ($this->dto->getType() == ExperienceType::EXPERIENCE->value) {
            $this->basePrice = $total_guests > 0 ? $dynamicPrice * $total_guests : $dynamicPrice;
        }

        if ($this->dto->getType() == ExperienceType::STAY->value)  {
            $this->basePrice = $dynamicPrice;
        }

    }

    private function calculateFullDayPrice($dates)
    {
        $price = 0;
        
        if ($this->experience->full_day_allow_special_price == 1) {
            $selectedDays = json_decode($this->experience->full_day_days_selected, true) ?: []; // Fallback to an empty array

            foreach ($dates as $date) {
                $dayOfWeek = (new DateTime($date))->format('N');
                $price += in_array($dayOfWeek,$selectedDays)
                    ? $this->experience->full_day_special_price_after
                    : $this->experience->full_day_price_after;
            }
        } else {
            $price = count($dates) * $this->experience->full_day_price_after;
        }
        
        return $price;
    }

    private function calculateDayUsePrice($dates)
    {
        $price = 0;

        if ($this->experience->day_use_allow_special_price == 1) {
            $selectedDays = json_decode($this->experience->day_use_days_selected, true) ?: []; // Fallback to an empty array

            foreach ($dates as $date) {
                $dayOfWeek = (new DateTime($date))->format('N');
                $price += in_array($dayOfWeek,$selectedDays)
                    ? $this->experience->day_use_special_price_after
                    : $this->experience->price_after;
            }
        } else {
            $price = count($dates) * $this->experience->price_after;
        }
        
        return $price;
    }

    private function addAmenitiesPrice()
    {
        if (!empty($this->dto->getExtraServices())) {
            foreach ($this->dto->getExtraServices() as $extraService) {
                $extraServiceModel = Amenity::find($extraService['id']);

                if ($extraServiceModel) {
                    $this->basePrice += $extraServiceModel->price_after * $extraService['quantity'];
                }
            }
        }
    }

    private function calculateFinalPrice(): float
    {
        return round($this->basePrice, 2);
    }
}
