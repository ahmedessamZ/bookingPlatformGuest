<?php

namespace App\Http\Resources\Api\V1\Guest\Booking;


use App\Enum\RefundTypes;
use App\Helpers\CalculateRefund;
use App\Services\Booking\CancelBookingService;

trait HelperResource
{
    use CalculateRefund;

    private function getCancellationMessage()
    {
        $canCancel = app(CancelBookingService::class)->canCancelBooking($this);
        if ($canCancel) {
            $refundMessage = __("cancellation_message_full_refund");
            if ($this->getRefundType($this) == RefundTypes::HALF->value) {
                $refundMessage = __("cancellation_message_half_refund");
            }
            return $refundMessage;
        }
        return __("cannot_cancel");
    }
}
