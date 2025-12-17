<?php

namespace App\Services\Booking;

use App\Enum\CurrencyType;
use App\Models\Admin;
use App\DTOs\User\Booking\ApplyPromoCodeDto;
use App\DTOs\User\Booking\GetBookingDatesDto;
use App\Enum\BookingStatus;
use App\Models\Booking;
use App\Models\BookingAmenity;
use App\Models\BookingDate;
use App\Notifications\Booking\AdminAllBookingNotification;
use App\Notifications\Booking\FirebaseGuestBookExperienceNotification;
use App\Notifications\Booking\GuestCompanyPendingBookExperienceNotification;
use App\Notifications\Booking\HostBookExperienceNotification;
use App\Enum\ExperienceType;
use App\Services\Experience\GetExperienceDatesService;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Enum\DaysEnum;
use App\Enum\Months;
use Carbon\Carbon;
use Exception;
use App\DTOs\Common\AbstractDTO;
use App\Exceptions\PromoCodeException;
use App\Services\User\GetAuthService;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Enum\UserType;
use App\Models\User;
use Throwable;

class StoreBookingService
{
    private const ACTIVE_BOOKING_STATUSES = [
        BookingStatus::PENDING->value,
        BookingStatus::PAID->value,
        BookingStatus::NEW->value,
        BookingStatus::ACCEPTED->value
    ];

    private AbstractDTO $dto;
    private DiscountPriceCalculatorService $discountCalculator;
    private BasePriceCalculatorService $basePriceCalculatorService;
    private GetAuthService $authService;
    private $experience;
    private int|float $subTotalPrice;
    private $totalPrice;
    private $booking;
    private GetExperienceDatesService $getExperienceDatesService;
    private BookingRepositoryInterface $bookingRepository;
    /**
     * @var mixed
     */
    private $discountAmount;

    public function __construct(
        DiscountPriceCalculatorService $discountCalculator,
        BasePriceCalculatorService $basePriceCalculatorService,
        GetAuthService $authService,
        GetExperienceDatesService $getExperienceDatesService,
        BookingRepositoryInterface $bookingRepository
        
    )
    {
        $this->discountCalculator = $discountCalculator;
        $this->basePriceCalculatorService = $basePriceCalculatorService;
        $this->authService = $authService;
        $this->getExperienceDatesService = $getExperienceDatesService;
        $this->bookingRepository = $bookingRepository;
    }

    /**
     * @throws Throwable
     * @throws PromoCodeException
     */
    public function execute()
    {
        try {
            DB::beginTransaction();

            // Validate experience availability and booking constraints
            $this->validateBookingConstraints();

            // Calculate total price with discount Or Not Depend on promoCode in dto if exist
            $this->calculateTotalPrice();

            // Create booking
            $this->booking = $this->createBooking($this->totalPrice);

            // Create booking dates
            $this->createBookingDates($this->dto->getDates());

            // Create booking amenities
            $this->createBookingAmenities($this->dto->getExtraServices());

            DB::commit();

            // Send notifications
            if ($this->booking->user->type == UserType::COMPANY->value || $this->dto->isCreatedByAdmin()){
                $this->sendBookingNotifications();
            }
            return $this;

        } catch (PromoCodeException|Exception|Throwable $e) {
            DB::rollBack();
             throw $e;
        }
    }

    private function validateBookingConstraints()
    {
        $this->validateMinimumGuests();
        $this->validateMaximumGuests();
        $this->validateBookingDates();
        $this->validateNotBookingOwnExperience();
        $this->validateUniqueBookingDate();
    }

    private function validateMinimumGuests()
    {
        $totalGuests = $this->dto->getTotalGuestsCount();

        if ($this->dto->getType() == ExperienceType::EXPERIENCE->value) {
            $minimumGuests = $this->experience->min_guests;
        }else{
            $minimumGuests = $this->experience->full_day_min_guests;
        }

        if ($totalGuests < $minimumGuests) {
            throw new InvalidArgumentException(__('min_guests_should_be', ['number' => $minimumGuests]));
        }
    }

    /**
     * Validates if the total number of guests doesn't exceed maximum allowed
     *
     * @throws InvalidArgumentException
     */
    private function validateMaximumGuests(): void
    {
        $totalGuests = $this->dto->getTotalGuestsCount();
        $maximumGuests = $this->getMaximumAllowedGuests();

        if ($totalGuests > $maximumGuests) {
            $message = $maximumGuests > 0
                ? __('max_guests_should_be', ['number' => $maximumGuests])
                : __('experience_is_fully_booked');
            throw new InvalidArgumentException($message);
        }
    }

    /**
     * Get maximum allowed guests based on experience type and settings
     */
    private function getMaximumAllowedGuests(): int
    {
        if ($this->dto->getType() !== ExperienceType::EXPERIENCE->value) {
            return $this->experience->full_day_max_guests;
        }

        return $this->experience->is_group_booking_enabled 
            ? $this->getRemainingGuests()
            : $this->experience->max_guests;
    }

    /**
     * Calculate remaining available guest slots for group bookings
     */
    private function getRemainingGuests(): int
    {
        $dates = $this->dto->getDates()[0] ?? null;
        
        if (!$dates) {
            return $this->experience->max_guests;
        }

        $reservedGuests = Booking::where('experience_id', $this->experience->id)
            ->whereIn('status', self::ACTIVE_BOOKING_STATUSES)
            ->whereHas('dates', function ($query) use ($dates) {
                $query->where('booking_date', $dates);
            })
            ->sum(DB::raw('many_gentlemen + many_ladies + many_children'));

        return max($this->experience->max_guests - $reservedGuests, 0);
    }

    private function validateBookingDates()
    {
        if ($this->dto->isSwitchSpecialBooking() || $this->dto->isCreatedByAdmin()) {
            return;
        }
        foreach ($this->dto->getDates() as $date) {
            if (!$this->isDateValidForExperience($date)) {
                throw new InvalidArgumentException(__('date_invalid_experience'));
            }
        }
    }

    private function isDateValidForExperience(string $date): bool
    {
        $dateParse = Carbon::parse($date)->locale('en');
        $month = $dateParse->monthName;
        $day = $dateParse->dayName;

        $allowedMonths = $this->getAllowedMonths();
        $allowedDays = $this->getAllowedDays();

        return (empty($allowedMonths) || in_array($month, $allowedMonths)) &&
            (empty($allowedDays) || in_array($day, $allowedDays));
    }

    private function getAllowedMonths(): array
    {
        if (empty($this->experience->all_months) || $this->experience->all_months == 'null') {
            return $this->getMonthsList($this->experience->which_months);
        }
        return [];
    }

    private function getMonthsList($monthsStr): array
    {
        $monthsVal = explode(',', $monthsStr);
        $months = Months::cases();
        $list = [];
        foreach ($months as $value) {
            if (in_array($value->value, $monthsVal)) {
                array_push($list, $value->getNames()["en"]);
            }
        }
        return $list;
    }

    private function getAllowedDays(): array
    {
        if (empty($this->experience->all_days)) {
            return $this->getDaysList($this->experience->which_days);
        }
        return [];
    }

    private function getDaysList($daysStr): array
    {
        $daysVal = explode(',', $daysStr);
        $days = DaysEnum::cases();
        $list = [];
        foreach ($days as $dayNumber) {
            if (in_array($dayNumber->value, $daysVal)) {
                $list[] = $dayNumber->getLabel();
            }
        }

        return $list;
    }

    private function validateNotBookingOwnExperience()
    {
        if ($this->dto->isCreatedByAdmin()) {
            return;
        }

        if ($this->experience->user_id === $this->authService->execute()->id) {
            throw new InvalidArgumentException(__('You cannot book your own experience'));
        }
    }

    private function validateUniqueBookingDate()
    {
        if ($this->dto->isSwitchSpecialBooking() || $this->dto->isCreatedByAdmin()) {
            return;
        }

        if ($this->experience->is_group_booking_enabled) {
            return;
        }

        $existingBookings = Booking::where('experience_id', $this->experience->id)
            ->whereIn('status', [BookingStatus::PENDING->value, BookingStatus::PAID->value, BookingStatus::NEW->value, BookingStatus::ACCEPTED->value])
            ->pluck('id');


        $hasExistingBooingDates = BookingDate::whereIn('booking_id', $existingBookings)
            ->whereIn('booking_date', $this->dto->getDates())
            ->exists();

        if ($hasExistingBooingDates) {
            throw new InvalidArgumentException(__('dublicate date'));
        }
    }

    /**
     * @throws PromoCodeException
     */
    private function calculateDiscountTotalPrice()
    {
        $dto = $this->createApplyPromoCodeDto();

        $calculatedPrices = $this->discountCalculator
            ->setDto($dto)
            ->setExperience($this->experience)
            ->execute();

        $this->totalPrice =  $calculatedPrices['price_after_discount'];
        $this->subTotalPrice =  $calculatedPrices['base_price'];
        $this->discountAmount =  $calculatedPrices['discount_amount'];

        return $this;
    }

    /**
     * @throws PromoCodeException
     */
    private function calculateTotalPrice()
    {
        $this->dto->getPromoCode() ? $this->calculateDiscountTotalPrice() : $this->calculateBaseTotalPrice();
    }

    /**
     * @throws PromoCodeException
     */
    private function calculateBaseTotalPrice()
    {
        $calculatedPrices = $this->basePriceCalculatorService
            ->setDto($this->dto)
            ->setExperience($this->experience)
            ->execute();
        
        $this->totalPrice =  $calculatedPrices['base_price'];
        $this->subTotalPrice =  $calculatedPrices['base_price'];
            
        return $this;
    }

    private function createApplyPromoCodeDto(): ApplyPromoCodeDto
    {
        return new ApplyPromoCodeDto([
            'experience_id' => $this->experience->id,
            'dates' => $this->dto->getDates(),
            'type' => $this->dto->getType(),
            'guests' => $this->dto->getGuests(),
            'extra_services' => $this->dto->getExtraServices(),
            'promo_code' => $this->dto->getPromoCode(),
            "currency"  => CurrencyType::SAR->value
        ]);
    }

    public function setExperience(Model $experience): self
    {
        $this->experience = $experience;
        return $this;
    }

    public function setDto(AbstractDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    private function createBooking(float $totalPrice)
    {
        if ($this->dto->isCreatedByAdmin()) {
            $userId = $this->dto->getAdminUserId(); // This should be the guest user ID, not admin ID
            $user = User::find($userId);
            
            if (!$user) {
                throw new InvalidArgumentException('Selected guest user not found');
            }
        } else {
            $user = (new GetAuthService())->execute();
            $userId = $this->authService->execute()->id;
        }

        return Booking::create([
            'booking_ref' => $this->dto->getBookingRef(),
            'many_gentlemen' => $this->dto->getMaleGuestsCount(),
            'many_ladies' => $this->dto->getFemaleGuestsCount(),
            'many_children' => $this->dto->getChildrenGuestsCount(),
            'user_id' => $userId,
            'experience_id' => $this->experience->id,
            'total_price' => $totalPrice,
            'mc_gross' => $this->subTotalPrice,
            'special_booking_start_time' => $this->dto->getTime(),
            'switch_special_booking' => $this->dto->isSwitchSpecialBooking(),
            'code' => $this->dto->getPromoCode(),
            'discount' => $this->discountAmount,
            'notes' => $this->dto->getNotesForHost(),
            'booking_type' => $this->getBookingType(),
            'status' => $this->determineBookingStatus($user),
            'booked_time_slot' => $this->dto->getBookedTimeSlot(),
            'created_by_admin'   => $this->dto->isCreatedByAdmin() ? true : false,
        ]);
    }

    private function getBookingType()
    {
        return $this->dto->getType() == ExperienceType::STAY->value ? 'full_day' : 'day_use';
    }

    private function createBookingDates(array $dates)
    {
        $datesDto = new GetBookingDatesDto([
            'experience_id' => $this->experience->id,
            'start_date' => min($dates),
            'end_date' => max($dates),
            'type' => $this->dto->getType(),
            'available_days' => true // We want available dates
        ]);

        // Set the DTO and get date pricing information
        $this->getExperienceDatesService->setDto($datesDto)->execute();

        // Create booking dates with their specific prices
        foreach ($dates as $date) {
            $pricing = $this->calculateDatePricing($date);

            BookingDate::create([
                'booking_date' => $date,
                'booking_id' => $this->booking->id,
                'price' => $pricing['final_price'],
            ]);

        }
    }
    private function calculateDatePricing(string $dateString): array
    {
        $date = Carbon::parse($dateString);

        // Use GetExperienceDatesService's pricing calculation
        return $this->getExperienceDatesService->calculatePricing(
            $date,
            $this->experience
        );
    }

    // Helper methods for getting days and months (same as in original code)
    private function createBookingAmenities(array $extraServices)
    {
        foreach ($extraServices as $service) {
            BookingAmenity::create([
                'booking_id' => $this->booking->id,
                'amenity_id' => $service['id'],
                'booked_quantity' => $service['quantity'],
            ]);
        }
    }

    private function sendBookingNotifications()
    {
        // For admin bookings, skip company type check since admin creates on behalf of users
        $host = $this->booking->experience->user;
        $user = $this->booking->user;
        $admin = Admin::where("email", env('NOTIFICATION_ADMIN'))->first();
        $guest = $this->dto->isCreatedByAdmin() ? $user : $this->authService->execute();
        
        try {
            if ($admin) {
                $admin->notify(new AdminAllBookingNotification($this->booking, 'new_booking'));
            }
        } catch (Exception $exception) {
            Log::error('AdminAllBookingNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $user->notify(new GuestCompanyPendingBookExperienceNotification($this->booking));
        } catch (Exception $exception) {
            Log::error('GuestCompanyPendingBookExperienceNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $host->notify(new HostBookExperienceNotification($this->booking));
        } catch (Exception $exception) {
            Log::error('HostBookExperienceNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }
        
        try {
            $guest->notify(new FirebaseGuestBookExperienceNotification($this->booking->id));
        } catch (Exception $e) {
            Log::error('FirebaseGuestBookExperienceNotification ERROR: ' . $e->getMessage(), ['exception' => $e]);
        }
    }

    /**
     * @return mixed
     */
    public function getTotalPrice()
    {
        return (float)$this->totalPrice;
    }

    /**
     * @return mixed
     */
    public function getBooking()
    {
        return $this->booking;
    }

    /**
     * @return mixed
     */
    public function getBookingId()
    {
        return $this->getBooking()->id;
    }

    /**
     * @return mixed
     */
    public function getBookingRef()
    {
        return $this->getBooking()->booking_ref;
    }

    /**
     * Determine booking status based on user type and booking context
     */
    private function determineBookingStatus($user): string
    {
        // For admin-created bookings, always start with NEW status
        if ($this->dto->isCreatedByAdmin()) {
            return BookingStatus::NEW->value;
        }

        // For regular bookings, use existing logic
        return ($user->isUser() || $user->isHost()) 
            ? BookingStatus::NEW->value 
            : BookingStatus::PENDING->value;
    }
}
