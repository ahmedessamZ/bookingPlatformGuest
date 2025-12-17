<?php

namespace App\Http\Resources\Api\V1\Host\Booking;

use App\Helpers\CalculateRefund;
use App\Services\Booking\CancelBookingService;
use App\Enum\BookingStatusEnum;
use App\Enum\UserType;

trait HelperResource
{
    use CalculateRefund;

    private function getCancellationMessageHost()
    {
        $canCancel = app(CancelBookingService::class)->canCancelBooking($this);
        if ($canCancel) {
            return  __("cancellation_message_full_refund");
        }
        return __("cannot_cancel");
    }

    private function hostCanApproved()
    {
        return $this->status == BookingStatusEnum::PENDING->value ||
        (
            in_array($this->user->type, [UserType::USER->value, UserType::HOST->value]) &&
            $this->status == BookingStatusEnum::PAID->value
        );
    }

    private function hostCanReject()
    {
        return $this->status == BookingStatusEnum::PENDING->value ||
        (
            in_array($this->user->type, [UserType::USER->value, UserType::HOST->value]) &&
            $this->status == BookingStatusEnum::PAID->value
        );
    }

    private function hostCanCancel()
    {
        return $this->status == BookingStatusEnum::ACCEPTED->value ||
        (
            $this->user->type == UserType::COMPANY->value &&
            $this->status == BookingStatusEnum::PAID->value
        );
    }
}
