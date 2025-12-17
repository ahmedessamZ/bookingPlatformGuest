<?php
/**
 * CancelBookingService handles the cancellation of bookings and processes refunds.
 * It validates the user's authorization to cancel a booking, checks if the booking can be canceled,
 * updates the booking status, calculates the refund amount, and processes the refund.
 * If the refund is successful, it records the refund order in the database.
 * In case of any errors during the process, it rolls back the transaction and returns an error message.
 */

namespace App\Services\Booking;

use App\Classes\Payment\DTOs\HandleCallbackDTO;
use App\Classes\Payment\Responses\HandleCallbackResponse;
use App\DTOs\User\Booking\CallBackPaymentDto;
use App\Enum\BookingStatus;
use App\Events\AfterPayBooking;
use App\Models\Booking;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Classes\Payment\PaymentInterface;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Mockery\Exception;

class CallbackPaymentService
{
    private BookingRepositoryInterface $bookingRepository;
    private PaymentInterface $payment;

    // Constructor to initialize dependencies
    public function __construct(
        BookingRepositoryInterface $bookingRepository,
        PaymentInterface $payment
    ) {
        $this->bookingRepository = $bookingRepository;
        $this->payment = $payment;
    }

    // Main method to execute the cancellation process
    public function execute(CallBackPaymentDto $callBackPaymentDto)
    {
        $booking = $this->bookingRepository->getBookingByRef($callBackPaymentDto->getMerchantReferenceId());
        if (!$booking) {
            Log::error("[CallbackPaymentService] Booking Not Found", [
                'fort_id' => $callBackPaymentDto->getTransactionId(),
            ]);
            return [
                "success" => false,
                "message" => "BOOKING_NOT_FOUND"
            ];
        }

        //if booking is already paid
        if ($booking->isPaid()) {
            Log::error("[CallbackPaymentService] Booking Is Paid", [
                'booking_id' => $booking->id,
            ]);
            return [
                "success" => true,
                "message" => "BOOKING_IS_PAID"
            ];
        }

        //if callback for refund
        if ($callBackPaymentDto->transactionIsRefunded()) {
            Log::error("[CallbackPaymentService] Refund", [
                'booking_id' => $booking->id,
            ]);
            return [
                "success" => true,
                "message" => $callBackPaymentDto->getMessage()
            ];
        }

        $dto = new HandleCallbackDTO(array_merge($callBackPaymentDto->toArray(), ["booking_id" => $booking->id]));
        $result = $this->payment->handleCallback($dto);

        if (!$result->isSuccess()) {
            return [
                "success" => false,
                "message" => $result->getMessage()
            ];
        }

        // Record the order for the successful transaction
        $this->addOrderRecord($booking, $result);

        // Update the booking status to PAID
        $booking->update([
            'status' => BookingStatus::PAID->value
        ]);

        //notify admin, host and user
        try {
            AfterPayBooking::dispatch($booking);
        }catch (\Exception $exception) {
            Log::error($exception->getMessage(), $exception->getTrace());
        }

        // Return success response
        Log::info("[CallbackPaymentService] Payment confirmed successfully", [
            'booking_id' => $booking->id,
            'transaction_id' => $result->getMerchantReferenceId(),
            'amount' => $result->getAmount()
        ]);

        return [
            "success" => true,
            "message" => $result->getMessage()
        ];
    }

    // Add a record of the refund order to the database
    private function addOrderRecord(Booking $booking, HandleCallbackResponse $callbackResponse)
    {
        try {
            Order::updateOrCreate(
                [
                    'booking_id' => $booking->id,
                    'booking_ref' => $booking->booking_ref,
                ],
                [
                'transaction_id' => $callbackResponse->getMerchantReferenceId(),
                'fort_id' => $callbackResponse->getTransactionId(),
                'user_id' => $booking->user_id,
                'amount' => $callbackResponse->getAmount(),
                'transaction_type' => 'purchase'
            ]);
        }catch (Exception $exception) {
            Log::error("[CallbackPaymentService] Failed to create refund order record", [
                'error' => $exception->getMessage(),
                'trace' => $exception->getTrace()
            ]);
        }
    }

}
