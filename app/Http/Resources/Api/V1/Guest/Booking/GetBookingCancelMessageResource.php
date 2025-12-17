<?php

namespace App\Http\Resources\Api\V1\Guest\Booking;


use App\Http\Resources\Api\V1\Booking\Request;
use App\Services\Booking\CancelBookingService;
use Illuminate\Http\Resources\Json\JsonResource;

class GetBookingCancelMessageResource extends JsonResource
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
            'can_cancel' => app(CancelBookingService::class)->canCancelBooking($this),
            'cancellation_message' => $this->getCancellationMessage(),
        ];
    }
}
