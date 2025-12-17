<?php

namespace App\Http\Resources\Api\V1\Host\Booking;

use App\Services\Booking\RejectBookingService;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingCancelMessageResource extends JsonResource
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
            'can_cancel' => app(RejectBookingService::class)->canRejectBooking($this),
            'cancellation_message' => $this->getCancellationMessageHost(),
            'cancellation_reasons'     => [
                [
                    "value"       => __("Guest intends to violate house rules"),
                    "key"     => "violate_house_rules",
                    "checked"   => false,
                ],
                [
                    "value"       => __("Guest failed to respond to host inquiries"),
                    "key"     => "failed_host_inquiries",
                    "checked"   => false,
                ],
                [
                    "value"       => __("Schedule conflict"),
                    "key"     => "schedule_conflict",
                    "checked"   => true,
                ],
                [
                    "value"       => __("Payment issues"),
                    "key"     => "payment_issues",
                    "checked"   => false,
                ],
                [
                    "value"       => __("Others"),
                    "key"     => "others",
                    "checked"   => false,
                ],
            ]
        ];
    }
}
