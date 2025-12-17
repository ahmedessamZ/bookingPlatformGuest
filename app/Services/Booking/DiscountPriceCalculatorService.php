<?php

namespace App\Services\Booking;

use App\DTOs\User\Booking\ApplyPromoCodeDto;
use App\Enum\ExperienceType;
use App\Models\Amenity;
use App\Enum\PromoCodeTypes;
use App\Models\PromoCode;
use DateTime;
use App\Exceptions\PromoCodeException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class DiscountPriceCalculatorService
{
    const ERROR_CODE_INVALID = Response::HTTP_UNPROCESSABLE_ENTITY;
    private $basePrice = 0;
    private ApplyPromoCodeDto $dto;
    private Model $experience;
    /**
     * @var \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|object|null
     */
    private $promoCode;

    public function setDto(ApplyPromoCodeDto $dto): self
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
            'discount_amount' => getPriceByCurrency($this->calculateDiscountAmount(), $this->dto->getCurrency() ?? Str::upper(request()->header('Accept-Currency'))),
            'price_after_discount' => getPriceByCurrency($this->calculateFinalPrice(), $this->dto->getCurrency() ?? Str::upper(request()->header('Accept-Currency'))),
            'base_price' => getPriceByCurrency($this->basePrice, $this->dto->getCurrency() ?? Str::upper(request()->header('Accept-Currency'))),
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

    private function calculateFullDayPrice($dates) //ful_day = stay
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

    private function calculateDayUsePrice($dates)  //DayUse = experience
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
            $price = $this->experience->price_after;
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

    /**
     * @throws PromoCodeException
     */
    private function calculateDiscountAmount()
    {
        try {
            $this->getPromocodeStatus();
            return round($this->basePrice * ($this->promoCode->discount / 100), 2);
        } catch (PromoCodeException $e) {
            throw new PromoCodeException(
                $e->getMessage(),
                self::ERROR_CODE_INVALID
            );
        }
    }

    /**
     * @throws PromoCodeException
     */
    private function getPromocodeStatus(): void
    {
        if (!$this->dto->getPromoCode()) {
            throw new PromoCodeException(
                trans('invalid_code'),
                self::ERROR_CODE_INVALID
            );
        }

        $this->promoCode = Promocode::where('code', $this->dto->getPromoCode())
            ->active()
            ->first();

        if (!$this->promoCode) {
            throw new PromoCodeException(
                trans('invalid_code'),
                self::ERROR_CODE_INVALID
            );
        }

        if (!$this->promoCode->isExpire()) {
            if ($this->promoCode->isUpcoming()) {
                throw new PromoCodeException(
                    trans('upcoming_code'),
                    self::ERROR_CODE_INVALID
                );
            }
            throw new PromoCodeException(
                trans('expired_code'),
                self::ERROR_CODE_INVALID
            );
        }

        if ($this->promoCode->type == PromoCodeTypes::ONE_TIME->value &&
            $this->promoCode->isAvailableForApiUser()) {
            throw new PromoCodeException(
                trans('already_used'),
                self::ERROR_CODE_INVALID
            );
        }

    }

    private function calculateFinalPrice()
    {
        return round($this->basePrice - $this->calculateDiscountAmount(), 2);
    }
}
