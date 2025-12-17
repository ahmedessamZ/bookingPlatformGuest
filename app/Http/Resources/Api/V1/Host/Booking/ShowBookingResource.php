<?php

namespace App\Http\Resources\Api\V1\Host\Booking;

use App\Enum\BookingStatus;
use App\Enum\CurrencyType;
use App\Enum\ExperienceType;
use App\Http\Resources\Api\V1\Guest\Experience\GetExperienceGalleryResource;
use App\Http\Resources\Api\V1\Host\Experience\ExperienceExtraServicesResource;
use App\Http\Resources\Common\MediaResource;
use App\Models\Media;
use App\Services\Booking\RejectBookingService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class ShowBookingResource extends JsonResource
{
    use HelperResource;

    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'experience_id' => $this->experience->id,
            'experience_type' => $this->getExperienceType(),
            'title' => getLocalizedKey($this->experience, "title"),
            "rate" => number_format($this->experience->rate, 1),
            'status' => BookingStatus::getStatus($this->status),
            'time' => $this->special_booking_start_time,
            "city" => getLocalizedKey($this->experience->city, "name"),
            'price_unit' =>  $this->getPriceUnit(),
            'price' => getPriceByCurrency($this->starting_price, Str::upper($request->header('Accept-Currency'))),
            "currency" => [
                'name' => CurrencyType::getCurrencyTranslation($request->header('Accept-Currency'), $request->header('Accept-Language'))
            ],
            'image' => new GetExperienceGalleryResource(
                $this->experience->getIsFeaturedImage()
            ),
            'formatted_dates' => $this->formatted_dates,
            "about_user" => new BookingUserDetailsResource($this->user),
            "location" => [
                "lat" => (float)$this->experience->lat,
                "lng" => (float)$this->experience->long,
                "address" => $this->full_address
            ],
            "extra_services" => ExperienceExtraServicesResource::collection($this->amenitiesRelation),
            'notes_for_host' => $this->notes,
            "special_requests" => getLocalizedKey($this->experience, "special_requests"),
            'type' => $this->getType(),
            'can_cancel' => $this->hostCanCancel(),
            "promo_code" => $this->code ? [
                'code' => $this->code,
                'amount' => $this->discount
            ] : null,
            'dates' => BookingDatesResource::collection($this->bookingDates),
            'booked_time_slot' => getLocalizedTimeSlot($request->header('Accept-Language', 'en'), $this->booked_time_slot), 
            'number_of_guests' => $this->many_gentlemen + $this->many_ladies + $this->many_children,
            'guests' => [
                'males' => $this->many_gentlemen,
                'females' => $this->many_ladies,
                'children' => $this->many_children,
            ],
            'sub_total' => round($this->mc_gross, 2),
            'total_price' => round($this->total_price, 2),
            'has_special_booking_time' => (bool)$this->time,
            'has_review' => $this->hasReview(),
            'cancellation_message' => $this->getCancellationMessageHost(),
            "number_of_days" => $this->dates()->count(),
            "can_approve" => $this->hostCanApproved(),
            "can_reject" => $this->hostCanReject(),
        ];
    }

    private function getType()
    {
        return $this->booking_type == "full_day" ? ExperienceType::STAY->value : ExperienceType::EXPERIENCE->value;
    }

    private function getExperienceType()
    {
        return ExperienceType::getType($this->experience->is_full_day_enabled, $this->experience->is_day_use_enabled);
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
