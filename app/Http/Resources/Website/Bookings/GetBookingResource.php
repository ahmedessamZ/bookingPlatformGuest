<?php

namespace App\Http\Resources\Website\Bookings;


use App\Enum\BookingStatus;
use App\Enum\CurrencyType;
use App\Enum\ExperienceType;
use App\Http\Resources\Api\V1\Guest\Experience\GetExperienceGalleryResource;
use App\Services\Booking\CancelBookingService;
use Exception;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\Website\Bookings\HelperResource;
use App\Http\Resources\Website\Bookings\GetBookingDatesResource;
use Illuminate\Support\Str;
use Carbon\Carbon;

class GetBookingResource extends JsonResource
{
    use HelperResource;

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'experience_id' => $this->experience->id,
            'experience_type' => $this->getExperienceType(),
            'title' => getLocalizedKey($this->experience, "title"),
            'description' => getLocalizedKey($this->experience, "description"),
            "number_of_days" => $this->dates()->count(),
            'status' =>  $this->status,
            "currency" => [
                'name'=>CurrencyType::getCurrencyTranslation(CurrencyType::SAR->value, $request->header('Accept-Language'))
            ],
            'image' => new GetExperienceGalleryResource(
                $this->experience->getIsFeaturedImage()
            ),
            'date' => $this->formatted_dates,
            'booked_time_slot' => getLocalizedTimeSlot($request->header('Accept-Language', 'en'), $this->booked_time_slot), 
            "location" => [
                "lat" => (float)$this->experience->lat,
                "lng" => (float)$this->experience->long,
                "address" => $this->getAddress()
            ],
            'type' => $this->getBookingType(),
            'can_cancel' => app(CancelBookingService::class)->canCancelBooking($this),
            'dates' =>  GetBookingDatesResource::collection($this->bookingDates),
            'number_of_guests' => $this->many_gentlemen +  $this->many_ladies +  $this->many_children,
            'price' => round($this->total_price, 2),
            'discount' => round($this->discount, 2),
            'cancellation_message' => $this->getCancellationMessage(),
            'has_special_booking_time' => (bool)$this->time,
            'switch_special_booking' => (bool)$this->switch_special_booking,
            'arrival_time' => $this->special_booking_start_time,
            'has_review' => $this->hasReview(),
            'host_name' => $this->experience->user->first_name . " " . $this->experience->user->last_name,
            'notes_for_host' => $this->notes,
            'experience_city' => getLocalizedKey($this->experience->city,"name"),
            'experience_rate' => number_format($this->experience->rate, 1),
            'experience_price' => getPriceByCurrency($this->experience->price_after, Str::upper($request->header('Accept-Currency'))),
            'stay_price' => getPriceByCurrency($this->experience->full_day_price_after, Str::upper($request->header('Accept-Currency'))),
            'price_unit' => $this->getPriceUnit(),
            'booked_aminties' => $this->amenities->map(function($amenity) use ($request) {
                return [
                    'id' => $amenity->id,
                    'name' => getLocalizedKey($amenity->amenity, 'name'),
                    'booked_quantity' => $amenity->booked_quantity,
                    'price' => getPriceByCurrency($amenity->amenity->price, Str::upper($request->header('Accept-Currency'))),
                    'price_after' => getPriceByCurrency($amenity->amenity->price_after, Str::upper($request->header('Accept-Currency'))),
                ];
            }),
            'can_pay' => $this->canPay(),

        ];
    }

    private function getAddress()
    {
        $address = "";
        if (auth()->check() &&  in_array($this->status, [BookingStatus::PENDING->value,BookingStatus::ACCEPTED->value, BookingStatus::PAID->value, BookingStatus::COMPLETED->value])) {
            $address = $this->full_address;
        } else {

            try {
                if (!empty( $this->map_response['results'])) {
                    $addressComponents = $this->map_response['results'][0]['address_components'];

                    foreach ($addressComponents as $component) {
                        if (in_array('country', $component['types'])) {
                            $address.= $component['long_name'];
                        }

                        if (in_array('locality', $component['types'])) {
                            $address.=" ";
                            $address.= $component['long_name'];
                        }
                        if (in_array('administrative_area_level_1', $component['types'])) {
                            $address.=" ";
                            $address.= $component['long_name'];
                        }

                    }


                }
            }catch (Exception $exception){
                Log::error('get Address Exception . ' . $exception->getMessage(), $exception->getTrace());
                return $address;
            }



        }


        return $address;
    }

    private function getBookingType()
    {
        return $this->booking_type == "full_day" ? ExperienceType::STAY->value : ExperienceType::EXPERIENCE->value;
    }

    private function getExperienceType()
    {
        return (int) ExperienceType::getType($this->experience->is_full_day_enabled, $this->experience->is_day_use_enabled);
    }

    private function getPriceUnit()
    {
        $type = ExperienceType::getType($this->experience->is_full_day_enabled, $this->experience->is_day_use_enabled);
        if ($type == ExperienceType::EXPERIENCE->value) {
            return __('per person');
        }
        return __('per night');
    }
}