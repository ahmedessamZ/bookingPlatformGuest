<?php
/**
 * CancelBookingService handles the cancellation of bookings and processes refunds.
 * It validates the user's authorization to cancel a booking, checks if the booking can be canceled,
 * updates the booking status, calculates the refund amount, and processes the refund.
 * If the refund is successful, it records the refund order in the database.
 * In case of any errors during the process, it rolls back the transaction and returns an error message.
 */

namespace App\Services\Booking;

use App\Classes\Payment\DTOs\RefundDTO;
use App\Classes\Payment\Responses\RefundResponse;
use App\DTOs\User\Booking\CancelBookingDto;
use App\Enum\BookingStatus;
use App\Enum\RefundTypes;
use App\Events\AfterCancelBooking;
use App\Events\AfterRejectBooking;
use App\Exceptions\RefundException;
use App\Helpers\CalculateRefund;
use App\Models\Booking;
use App\Notifications\Booking\FirebaseCancelBookExperienceNotification;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Classes\Payment\PaymentInterface;
use App\Models\Order;
use App\Services\User\GetAuthService;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Mockery\Exception;

class CancelBookingServiceBetta
{
    use CalculateRefund;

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
    public function execute(CancelBookingDto $cancelBookingDto)
    {
        // Get the authenticated user
        $user = (new GetAuthService())->execute();
        // Log::info("[CancelBookingService] Authenticated user retrieved", ['user_id' => $user->id]);

        // Retrieve the booking based on the provided booking ID
        $booking = $this->bookingRepository->find($cancelBookingDto->getBookingId());
        $booking->load(["dates", "user"]);

        // abort_if(!$booking, Response::HTTP_NOT_FOUND,  __('not_found'));
        // abort_if($booking->user_id != $user->id, Response::HTTP_FORBIDDEN,  __('unauthorized'));
        // abort_if(!$this->canCancelBooking($booking), Response::HTTP_BAD_REQUEST, __("cannot_cancel"));

        try {
            // Begin a database transaction
//            DB::beginTransaction();

            // Update the booking status to cancelled
            $oldStatus = $booking->status;
            Log::info("[CancelBookingService] Cancelling booking", [
                'booking_id' => $booking->id,
                'old_status' => $oldStatus
            ]);

            // Calculate the refund amount and process the refund if applicable
            if (($amount = $this->calculateRefund($oldStatus, $booking)) && $this->canRefundBooking($oldStatus, $booking)) {
                $refundDto = (new RefundDTO([]))
                    ->setBookingData($booking)
                    ->setAmount($amount);

                Log::info("[CancelBookingService] Processing refund", [
                    'booking_id' => $booking->id,
                    'refund_amount' => $amount
                ]);

                $result = $this->payment->refund($refundDto);
dd($result);
                // Check if the refund was successful
                if (!$result->isSuccess()) {
                    Log::error("[CancelBookingService] Refund failed", [
                        'booking_id' => $booking->id,
                        'message' => $result->getMessage()
                    ]);
                    throw new RefundException($result->getMessage());
                }

                // Record the order for the refund
                $this->addOrderRecord($booking, $result);
            }

            $booking->update([
                'status' => BookingStatus::CANCEL->value,
                'cancelled_by' => $cancelBookingDto->getCancellerBy(),
                'cancelled_note' => $cancelBookingDto->getNote()
            ]);

            // Commit the transaction
//            DB::commit();

            // Return success response
            Log::info("[CancelBookingService] Booking cancelled successfully", [
                'booking_id' => $booking->id
            ]);

            try {
                // $refundType = ($this->getRefundType($booking) == RefundTypes::HALF->value) ? "guest_half_refund" : "guest_refund";
                $refundType =  "guest_refund";
                // AfterCancelBooking::dispatch($booking, $refundType);
            }catch (\Exception $exception) {
                Log::error($exception->getMessage(), $exception->getTrace());
            }


            return [
                "success" => true,
                "message" => __("cancelled_successfully")
            ];
        } catch (RefundException $exception) {
            // Rollback the transaction in case of an error
//            DB::rollBack();
            Log::error("[CancelBookingService] Refund exception occurred", [
                'error' => $exception->getMessage()
            ]);
            throw $exception;
        } catch (\Exception $exception) {
            Log::error("[CancelBookingService] An unexpected error occurred", [
                'error' => $exception->getMessage()
            ]);
            throw $exception;
        }
    }

    // Check if the booking can be cancelled based on its status
    public function canCancelBooking($booking)
    {
        return (Carbon::today()->lessThanOrEqualTo($booking->getFirstDate()) || $booking->user->isCompany()) && in_array($booking->status, [
            BookingStatus::NEW->value,
            BookingStatus::PENDING->value,
            BookingStatus::ACCEPTED->value,
            BookingStatus::PAID->value
        ]);
    }

    // Add a record of the refund order to the database
    private function addOrderRecord(Booking $booking, RefundResponse $refundResponse)
    {
        try {
            Order::Create([
                'booking_id' => $booking->id,
                'booking_ref' => $booking->booking_ref,
                'transaction_id' => $refundResponse->getMerchantReferenceId(),
                'fort_id' => $refundResponse->getTransactionId(),
                'user_id' => $booking->user_id,
                'amount' => $refundResponse->getAmount(),
                'transaction_type' => 'refund'
            ]);
        }catch (Exception $exception) {
            Log::error("[CancelBookingService] Failed to create refund order record", [
                'error' => $exception->getMessage(),
                'trace' => $exception->getTrace()
            ]);
        }
    }

    // Check if the booking is eligible for a refund
    private function canRefundBooking($oldStatus, Booking $booking): bool
    {
        // Check if refund feature is enabled
        if (!env('REFUND_PAYFORT_ENABLED')) {
            Log::warning("[CancelBookingService] Refund feature is not enabled");
            return false;
        }

        // Ensure the booking has a valid order and transaction type
        if (!$booking->order || !$booking->order->fort_id || $booking->order->transaction_type == "refund") {
            Log::warning("[CancelBookingService] Booking is not eligible for refund", [
                'booking_id' => $booking->id
            ]);
            return false;
        }

        return true;
    }
}
