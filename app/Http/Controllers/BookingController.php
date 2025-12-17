<?php

namespace App\Http\Controllers;

use App\Enum\ExperienceType;
use App\Models\Experience;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\DTOs\User\Booking\GetBookingDatesDto;
use App\Services\Experience\GetExperienceByIdService;
use App\Services\Experience\GetExperienceDatesService;
use App\Services\Experience\GetSuggestedExperiencesService;
use App\Http\Resources\Website\Experience\GetExperienceDetailsResource;
use App\Services\Booking\GenerateInitialTokenPaymentService;
use App\DTOs\User\Booking\StoreBookingtDto;
use App\Services\Booking\StoreBookingService;
use App\Services\User\GetAuthService;
use Illuminate\Support\Facades\Log;
use App\Exceptions\PromoCodeException;
use Carbon\Carbon;

class BookingController extends BaseController
{
    public function __construct(
        public GetExperienceByIdService $getExperienceByIdService,
        public GetSuggestedExperiencesService $getSuggestedExperiencesService,
        public GetExperienceDatesService $GetExperienceDatesService,
        public StoreBookingService  $storeBookingService,
        public GenerateInitialTokenPaymentService $generateInitialTokenPaymentService
    )
    {
        parent::__construct();
    }

    public function checkout(Request $request): view
    {
        $request->validate(['booked_date' => 'required'], ['booked_date.required' => __('Please select a booking date'),]);

        $experience = $this->getExperienceByIdService->setExperienceId($request->experience_id)->execute();

        $datesDto = new GetBookingDatesDto([
            'experience_id' => $experience->id,
            'start_date' => Carbon::now()->format('Y-m-d'),
            'end_date' => Carbon::now()->addMonths(12)->format('Y-m-d'),
            'available_days' => true,
            'type' => ExperienceType::getType($experience->is_full_day_enabled, $experience->is_day_use_enabled),
        ]);

        $dates = $this->GetExperienceDatesService->setDto($datesDto)->execute();
        $experienceDates = collect($dates)->pluck('date')->toArray();

        $experienceResource = new GetExperienceDetailsResource($experience);
        $experienceData = collectionToArray($experienceResource);
        $experiencesData = $experienceData['data'] ?? [];
        
        return view('pages.checkout', [
            'experience' => $experiencesData,
            'experienceDates' => $experienceDates,
        ]);
    }

    public function store(Request $request)
    {
        try{
            $this->validateData($request);

            $dto = new StoreBookingtDto($request->all());
            $user = (new GetAuthService())->execute();
        
            $experience = $this->getExperienceByIdService->setExperienceId($dto->getExperienceId())->execute();
            $booking = $this->storeBookingService->setDto($dto)->setExperience($experience)->execute();

            
            return view('pages.booking-completed', [
                'booking' => $booking->getbooking(),
                'user' => $user
            ]);
            
        } catch (\InvalidArgumentException | PromoCodeException $e) {
            Log::error($e->getMessage());
            throw \Illuminate\Validation\ValidationException::withMessages([
                'dates' => [$e->getMessage()]
            ]);
        }
    }

    public function validateData($request)
    {
        $request->validate([
            'promo_code' => 'nullable|max:50|exists:promocodes,code,activation,1',
        ]);
    
        $dates = $this->extractDates($request);
    
        $extraServices = json_decode($request->extra_services, true) ?? [];
    
        $request->merge([
            'dates' => $dates,
            'device_id' => 'website',
            'guests' => [
                'males' => $request->males,
                'females' => $request->females,
                'children' => $request->children,
            ],
            'extra_services' => array_values($extraServices),
        ]);
    
        $this->validateGuestCount($request);
    }
    
    private function extractDates($request)
    {
        if ($request->type == 1) {
            $request->validate(['date_input' => 'required']);
            return [$request->date_input];
        }
    
        $request->validate(['date_range_input' => 'required']);
    
        [$from, $to] = explode(' to ', $request->date_range_input);
    
        return $this->getDatesFromRange($from, $to);
    }
    
    private function getDatesFromRange($from, $to)
    {
        $dates = [];
        $startDate = Carbon::parse($from);
        $endDate = Carbon::parse($to);
    
        while ($startDate->lt($endDate)) {
            $dates[] = $startDate->toDateString();
            $startDate->addDay();
        }

        return $dates;
    }
    
    private function validateGuestCount($request)
    {
        $experience = Experience::find($request->experience_id);
        $minimumGuests = ($request->type == ExperienceType::EXPERIENCE->value)
            ? $experience->min_guests
            : $experience->full_day_min_guests;
    
        $totalGuests = (int) $request->males + (int) $request->females + (int) $request->children;
    
        if ($totalGuests < $minimumGuests) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'guests' => __('minimum_guests').' '. $minimumGuests
            ]);
        }
    }
}
