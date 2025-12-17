<?php

namespace App\Http\Resources\Api\V1\Host\Booking;


use App\Enum\BookingStatus;
use App\Enum\CurrencyType;
use App\Enum\ExperienceType;
use App\Http\Resources\Api\V1\Guest\Experience\GetExperienceGalleryResource;
use App\Http\Resources\Common\MediaResource;
use App\Models\Media;
use App\Services\Booking\CancelBookingService;
use App\Services\Booking\RejectBookingService;
use Exception;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingListResource extends JsonResource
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
            "number_of_days" => $this->dates()->count(),
            'status' =>  BookingStatus::getStatus($this->status),
            "currency" => [
                'name'=> CurrencyType::getCurrencyTranslation($request->header('Accept-Currency'), $request->header('Accept-Language'))
            ],
            'image' => new GetExperienceGalleryResource(
               $this->experience->getIsFeaturedImage()
            ),
            'date' => $this->formatted_dates,
            "location" => [
                "lat" => (float)$this->experience->lat,
                "lng" => (float)$this->experience->long,
                "address" => $this->full_address
            ],
            'type' => $this->getBookingType(),
            'can_cancel' => $this->hostCanCancel(),
            "can_approve" => $this->hostCanApproved(),
            "can_reject" => $this->hostCanReject(),
            'dates' =>  BookingDatesResource::collection($this->bookingDates),
            'number_of_guests' => $this->many_gentlemen +  $this->many_ladies +  $this->many_children,
            'price' => round($this->total_price, 2),
            'cancellation_message' => $this->getCancellationMessageHost(),
            'has_special_booking_time' => (bool)$this->time,
            'has_review' => $this->hasReview(),
            "city" => getLocalizedKey($this->experience->city, "name"),
        ];
    }

    private function getBookingType()
    {
        return $this->booking_type == "full_day" ? ExperienceType::STAY->value : ExperienceType::EXPERIENCE->value;
    }

    private function getExperienceType()
    {
        return ExperienceType::getType($this->experience->is_full_day_enabled, $this->experience->is_day_use_enabled);
    }
}
