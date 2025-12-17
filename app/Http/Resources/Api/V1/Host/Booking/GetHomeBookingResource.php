<?php

namespace App\Http\Resources\Api\V1\Host\Booking;


use App\Enum\BookingStatus;
use App\Enum\CurrencyType;
use App\Enum\ExperienceType;
use App\Http\Resources\Api\V1\Guest\Experience\GetExperienceGalleryResource;
use App\Http\Resources\Common\MediaResource;
use App\Models\Media;
use App\Services\Booking\CancelBookingService;
use Exception;
use Illuminate\Http\Resources\Json\JsonResource;

class GetHomeBookingResource extends JsonResource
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
            'title' => getLocalizedKey($this->experience, "title"),
            "number_of_days" => $this->dates()->count(),
            'status' => BookingStatus::getStatus($this->status),
            "currency" => [
                'name' => CurrencyType::getCurrencyTranslation($request->header('Accept-Currency'), $request->header('Accept-Language'))
            ],
            'image' => new GetExperienceGalleryResource(
                $this->experience->getIsFeaturedImage()
            ),
            'date' => $this->formatted_dates,
            'number_of_guests' => $this->many_gentlemen + $this->many_ladies + $this->many_children,
            'price' => round($this->total_price, 2),
            "can_approve" => $this->hostCanApproved(),
            "can_reject" => $this->hostCanReject(),
        ];
    }

    private function hostCanApproved(): bool
    {
        return in_array($this->status, BookingStatus::hostMappingPendingBookingStatus()) && is_null($this->accepted_at);
    }

    private function hostCanReject(): bool
    {
        return in_array($this->status, BookingStatus::hostMappingPendingBookingStatus()) && is_null($this->accepted_at);
    }
}
