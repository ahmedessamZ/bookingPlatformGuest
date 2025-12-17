<?php
/**
 * RejectBookingService handles the cancellation of bookings and processes refunds.
 * It validates the user's authorization to reject a booking, checks if the booking can be rejected,
 * updates the booking status, calculates the refund amount, and processes the refund.
 * If the refund is successful, it records the refund order in the database.
 * In case of any errors during the process, it rolls back the transaction and returns an error message.
 */

namespace App\Services\Booking;

use App\Classes\Payment\DTOs\RefundDTO;
use App\Classes\Payment\Responses\RefundResponse;
use App\DTOs\Host\Booking\RejectBookingDto;
use App\DTOs\User\Booking\CancelBookingDto;
use App\Enum\BookingStatus;
use App\Events\AfterApproveBooking;
use App\Events\AfterCancelByHostBooking;
use App\Events\AfterRejectBooking;
use App\Exceptions\RefundException;
use App\Helpers\CalculateRefund;
use App\Models\Booking;
use App\Notifications\Booking\FirebaseCancelBookExperienceNotification;
use App\Notifications\Booking\FirebaseRejectBookExperienceNotification;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Classes\Payment\PaymentInterface;
use App\Models\Order;
use App\Services\User\GetAuthService;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Mockery\Exception;

class HostCancelBookingService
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
    public function execute(RejectBookingDto $dto)
    {
        // Get the authenticated user
        $user = (new GetAuthService())->execute();
        Log::info("[RejectBookingService] Authenticated user retrieved", ['user_id' => $user ? $user->id : auth()->guard('admin')->user()->id]);

        // Retrieve the booking based on the provided booking ID
        $booking = $this->bookingRepository->find($dto->getBookingId());
        $booking->load(["dates", "experience"]);

        abort_if(!$booking, Response::HTTP_NOT_FOUND,  __('not_found'));
        if($dto->getIsAdminReject() !== "1"){
            abort_if($booking->experience->user_id != $user->id, Response::HTTP_FORBIDDEN,  __('unauthorized'));
        }
        abort_if(!$this->canRejectBooking($booking), Response::HTTP_BAD_REQUEST, __("cannot_cancel"));

        try {
            // Begin a database transaction
//            DB::beginTransaction();

            // Update the booking status to cancelled
            $oldStatus = $booking->status;
            Log::info("[RejectBookingService] Reject booking", [
                'booking_id' => $booking->id,
                'old_status' => $oldStatus
            ]);

            // Process the refund if applicable
            if ($this->canRefundBooking($oldStatus, $booking)) {
                $amount = $booking->order->amount;
                $refundDto = (new RefundDTO([]))->setBookingData($booking)->setAmount($amount);

                Log::info("[RejectBookingService] Processing refund", [
                    'booking_id' => $booking->id,
                    'refund_amount' => $amount
                ]);

                $result = $this->payment->refund($refundDto);

                // Check if the refund was successful
                if (!$result->isSuccess()) {
                    Log::error("[RejectBookingService] Refund failed", [
                        'booking_id' => $booking->id,
                        'message' => $result->getMessage()
                    ]);
                    throw new RefundException($result->getMessage());
                }

                // Record the order for the refund
                $this->addOrderRecord($booking, $result);
            }

            $booking->update([
                'status' =>  BookingStatus::CANCEL->value,
                'cancelled_by' => $dto->getCancellerBy(),
                'cancelled_note' => $dto->getNote()
            ]);

            // Commit the transaction
//            DB::commit();

            // Return success response
            Log::info("[RejectBookingService] Booking cancelled successfully", [
                'booking_id' => $booking->id
            ]);
        } catch (RefundException $exception) {
            // Rollback the transaction in case of an error
//            DB::rollBack();
            Log::error("[RejectBookingService] Refund exception occurred", [
                'error' => $exception->getMessage()
            ]);
            throw $exception;
        } catch (\Exception $exception) {
            Log::error("[RejectBookingService] An unexpected error occurred", [
                'error' => $exception->getMessage()
            ]);
            throw $exception;
        }

        //TODO please apply notifications event here
        try {
            AfterCancelByHostBooking::dispatch($booking);
        }catch (\Exception $exception) {
            Log::error($exception->getMessage(), $exception->getTrace());
        }

        return [
            "success" => true,
            "message" => __("The booking has been rejected, and the guest has been notified.")
        ];
    }

    // Check if the booking can be cancelled based on its status
    public function canRejectBooking($booking)
    {
        return (Carbon::today()->lessThanOrEqualTo($booking->getFirstDate())  || $booking->user->isCompany()) && in_array($booking->status, [
            BookingStatus::PENDING->value,
            BookingStatus::PAID->value,
            BookingStatus::ACCEPTED->value
        ]);
    }

    // Add a record of the refund order to the database
    public function addOrderRecord(Booking $booking, RefundResponse $refundResponse)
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
            Log::error("[RejectBookingService] Failed to create refund order record", [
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
            Log::warning("[RejectBookingService] Refund feature is not enabled");
            return false;
        }

        // Ensure the booking has a valid order and transaction type
        if (!($booking->order->fort_id ?? null) || $booking->order->transaction_type == "refund") {
            Log::warning("[RejectBookingService] Booking is not eligible for refund", [
                'booking_id' => $booking->id
            ]);
            return false;
        }

        return true;
    }
}
