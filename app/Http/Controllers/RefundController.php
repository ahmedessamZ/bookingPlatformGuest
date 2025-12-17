<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\DTOs\User\Booking\CancelBookingDto;
use App\Http\Requests\Api\User\Booking\CancelBookingRequest;
use App\Models\Booking;
use App\Services\Booking\CancelBookingServiceBetta;
use App\Helpers\CalculateRefund;

class RefundController extends Controller
{
    use CalculateRefund;
    public function __construct(protected CancelBookingServiceBetta $cancelBookingService,) 
    {
    }

    public function processRefund(CancelBookingRequest $cancelBookingRequest)
    {
        $booking = Booking::where('booking_ref', 'SorpX64yyB')->first();

        $dto = new CancelBookingDto(array_merge(["booking_id" => $booking->id], $cancelBookingRequest->all()));
        $this->cancelBookingService->execute($dto);

        return response()->json(['message' => 'Refund processed successfully']);
    }
}
