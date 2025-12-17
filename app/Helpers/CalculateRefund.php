<?php

namespace App\Helpers;

use App\Enum\BookingStatus;
use App\Enum\RefundTypes;
use App\Enum\UserType;

trait CalculateRefund
{
    private function calculateRefund($oldStatus, $booking)
    {
        $booking_date = $booking->getFirstDate();
        $hoursSinceBooking = now()->diffInHours($booking_date);
        $userType = $booking->user->type;
        $amount = 0;
        $refund_type = null;

        if ($userType == UserType::COMPANY->value) {
            $refund_type = $this->determineCompanyRefundType($oldStatus, $hoursSinceBooking);
        } elseif ($userType == UserType::USER->value) {
            $refund_type = $this->determineUserRefundType($oldStatus, $hoursSinceBooking);
        }

        if ($refund_type) {
            $amount = $this->calculateRefundAmountFromRefundType($refund_type, $booking->total_price);
        }

       return $amount;
    }

    private function determineCompanyRefundType($bookingStatus, $hoursSinceBooking) : ?string
    {
        $refundType = null;
        if ($bookingStatus == BookingStatus::PAID->value) {
            $refundType = $hoursSinceBooking <= 48 ? RefundTypes::HALF->value : RefundTypes::FULLY->value;
        }
        return $refundType;
    }

    private function determineUserRefundType($bookingStatus, $hoursSinceBooking) : ?string
    {
        $refundType = null;
        if (in_array($bookingStatus, [BookingStatus::PAID->value, BookingStatus::ACCEPTED->value])) {
            $refundType = $hoursSinceBooking <= 48 ? RefundTypes::HALF->value : RefundTypes::FULLY->value;
        }
        return $refundType;
    }

    private function calculateRefundAmountFromRefundType($refund_type, $amount)
    {
        if ($refund_type == RefundTypes::HALF->value) {
            return round($amount / 2,2);
        }
        return $amount;
    }

    public function getRefundType($booking)
    {
        $booking_date = $booking->getFirstDate();
        $hoursSinceBooking = now()->diffInHours($booking_date);
        $userType = $booking->user->type;
        $refund_type = null;
        if ($userType == UserType::COMPANY->value) {
            $refund_type = $this->determineCompanyRefundType($booking->status, $hoursSinceBooking);
        } elseif ($userType == UserType::USER->value) {
            $refund_type = $this->determineUserRefundType($booking->status, $hoursSinceBooking);
        }
        return $refund_type;
    }
}
