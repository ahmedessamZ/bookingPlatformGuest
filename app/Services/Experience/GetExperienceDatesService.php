<?php

namespace App\Services\Experience;

use App\DTOs\User\Booking\GetBookingDatesDto;
use App\Enum\ExperienceType;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Enum\DaysEnum;
use App\Enum\Months;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Enum\BookingStatus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class GetExperienceDatesService
{
    private ExperienceRepositoryInterface $experienceRepository;
    private BookingRepositoryInterface $bookingRepository;
    private GetBookingDatesDto $dto;

    public function __construct(ExperienceRepositoryInterface $experienceRepository, BookingRepositoryInterface $bookingRepository)
    {
        $this->experienceRepository = $experienceRepository;
        $this->bookingRepository = $bookingRepository;
    }

    public function setDto(GetBookingDatesDto $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function execute(): array
    {
        $experience = $this->experienceRepository->find($this->dto->getExperienceId());

        // Get disabled months
        $disabledMonths = $this->getDisabledMonths($experience);

        // Get disabled days
        $disabledDays = $this->getDisabledDays($experience);

        // Get booked dates
        $bookedDates = $this->getBookedDates($experience);
        
        // Calculate available and disabled dates with pricing
        return $this->calculateDatesWithPricing($experience, $disabledMonths, $disabledDays, $bookedDates);
    }

    private function getDisabledMonths($experience): array
    {
        if ($experience->all_months) {
            return [];
        }

        $months = Months::cases();
        $selectedMonths = explode(',', $experience->which_months);

        return array_map(function ($month) {return $month->value; },array_filter($months, function ($month) use ($selectedMonths) {
            return !in_array($month->value, $selectedMonths);
        }));
    }

    private function getDisabledDays($experience): array
    {
        if ($experience->all_days) {
            return [];
        }

        $allDays = DaysEnum::cases();
        $selectedDays = array_map('intval', explode(',', $experience->which_days));

        return array_map(function ($day) {return $day->value; },array_filter($allDays, function ($day) use ($selectedDays) {
            return !in_array($day->value, $selectedDays);
        }));
    }

    private function getBookedDates($experience): array
    {
        return $this->bookingRepository->getBookedDates(
            $experience->id,
            $this->dto->getStartDate(),
            $this->dto->getEndDate(),
            $experience->is_group_booking_enabled,
            $experience->max_guests
        );
    }

    private function calculateDatesWithPricing($experience, array $disabledMonths, array $disabledDays, array $bookedDates): array
    {
        $startDate = $this->dto->getStartDate();
        $endDate = $this->dto->getEndDate();
        $period = CarbonPeriod::create($startDate, $endDate);

        $availableDates = [];
        $disabledDates = [];

        foreach ($period as $date) {
            $dateStr = $date->format('Y-m-d');

            // Check if date is in disabled months
            $isDisabledMonth = !empty($disabledMonths) && in_array($date->month-1, array_keys($disabledMonths));

            // Check if date is in disabled days
            $isDisabledDay = !empty($disabledDays) && in_array($date->dayOfWeek, $disabledDays);

            // Check if date is booked
            $isBooked = in_array($dateStr, $bookedDates);

            if ($isDisabledMonth || $isDisabledDay || $isBooked) {
                $disabledDates[] = $dateStr;
            } else {
                $pricing = $this->calculatePricing($date, $experience);

                $availableDates[] = [
                    'date' => $dateStr,
                    'price' => $pricing['final_price'],
                ];
            }
        }
        
        $specificDates = $experience->specificDates->pluck('specific_date')->toArray();
        foreach ($specificDates as $specificDate) {

            if (!in_array($specificDate, $bookedDates)) {
                $pricing = $this->calculatePricing(Carbon::parse($specificDate), $experience);
                $availableDates[] = [
                    'date' => $specificDate,
                    'price' => $pricing['final_price'],
                ];
            }
        }

        return $this->dto->getAvailableDays() ? $availableDates : $disabledDates;

    }

    public function calculatePricing(Carbon $date, $experience): array
    {
        $isSpecialPriceDay = $this->isSpecialPriceDay($date, $experience);

        // Check if special pricing applies based on experience type
        if ($this->isSpecialPricingEnabled($experience) && $isSpecialPriceDay) {
            return [
                'base_price' => $this->getSpecialBasePrice($experience),
                'final_price' => $this->getSpecialFinalPrice($experience),
                'is_special_price' => true
            ];
        }

        // Regular pricing
        return [
            'base_price' => $this->getSpecialBasePrice($experience),
            'final_price' => $this->getSpecialBasePrice($experience),
            'is_special_price' => false
        ];
    }

    private function isSpecialPriceDay(Carbon $date, $experience): bool
    {
        // Get the day of week (0-6)
        $dayOfWeek = $date->dayOfWeek;
        $specialDays = [];
        // Get special days from the database
        if ($this->dto->getType() == ExperienceType::STAY->value && $experience->full_day_allow_special_price) {
            $specialDays = json_decode($experience->full_day_days_selected, true);
        }

        if ($this->dto->getType() == ExperienceType::EXPERIENCE->value && $experience->day_use_allow_special_price) {
            $specialDays = json_decode($experience->day_use_days_selected, true);
        }

        // Handle invalid JSON
        if (!is_array($specialDays)) {
            return false;
        }

        // Check if the current day is in the special days array
        return in_array($dayOfWeek, $specialDays);
    }

    private function isSpecialPricingEnabled($experience): bool
    {
        return $this->dto->getType() == ExperienceType::STAY->value
            ? $experience->full_day_allow_special_price
            : $experience->day_use_allow_special_price;
    }

    private function getSpecialBasePrice($experience)
    {
        return $this->dto->getType() == ExperienceType::STAY->value
            ? $experience->full_day_price_after
            : $experience->price_after;
    }

    private function getSpecialFinalPrice($experience)
    {

        return $this->dto->getType() == ExperienceType::STAY->value
            ? $experience->full_day_special_price_after
            : $experience->day_use_special_price_after;
    }

    private function getExperienceType($experience): string
    {
        return $this->dto->getType();
    }
}
