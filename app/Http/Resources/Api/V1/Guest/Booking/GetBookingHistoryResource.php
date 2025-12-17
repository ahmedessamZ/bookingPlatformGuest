<?php

namespace App\Http\Resources\Api\V1\Guest\Booking;


use App\Enum\BookingStatus;
use App\Enum\CurrencyType;
use App\Enum\ExperienceType;
use App\Http\Resources\Api\V1\Booking\Request;
use App\Http\Resources\Api\V1\Guest\Experience\GetExperienceGalleryResource;
use App\Http\Resources\Common\MediaResource;
use App\Models\Media;
use App\Services\Booking\CancelBookingService;
use Exception;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;

class GetBookingHistoryResource extends JsonResource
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
                'name'=>CurrencyType::getCurrencyTranslation(CurrencyType::SAR->value, $request->header('Accept-Language'))
            ],
            'image' => new GetExperienceGalleryResource(
                $this->experience->getIsFeaturedImage()
            ),
            'date' => $this->formatted_dates,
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
            'cancellation_message' => $this->getCancellationMessage(),
            'has_special_booking_time' => (bool)$this->time,
            'has_review' => $this->hasReview(),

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
}

//send to host -- send to user
// from host accept - reject
// user -> pay  - cancel
