<?php
/**
 * ConfirmBookingPayService handles the payment confirmation process for bookings.
 * It validates user authorization, checks booking status, retrieves transaction details,
 * and processes the payment. If successful, it updates the booking status to PAID
 * and records the transaction in the database. If there are any issues during the
 * transaction, it returns appropriate error messages.
 */

namespace App\Services\Booking;

use App\Events\AfterRejectBooking;
use App\Models\Admin;
use App\Classes\Payment\DTOs\GetTransactionDetailDTO;
use App\Classes\Payment\Responses\TransactionDetailResponse;
use App\DTOs\User\Booking\ConfirmBookingPayDto;
use App\Enum\BookingStatus;
use App\Events\AfterPayBooking;
use App\Models\Booking;
use App\Notifications\Booking\AdminAllBookingNotification;
use App\Notifications\Booking\HostBookExperienceNotification;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Classes\Payment\PaymentInterface;
use App\Models\Order;
use App\Services\User\GetAuthService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Mockery\Exception;

class ConfirmBookingPayService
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

    // Main method to execute the payment confirmation process
    public function execute(ConfirmBookingPayDto $confirmBookingPayDto)
    {
        // Get the authenticated user
        $user = (new GetAuthService())->execute();

        // Retrieve the booking based on the provided booking ID
        $booking = $this->bookingRepository->find($confirmBookingPayDto->getBookingId());
        $booking->load(["dates", "user"]);

        // Check if the booking exists and is authorized for the user
        abort_if(!$booking, Response::HTTP_NOT_FOUND, __('not_found'));
        abort_if($booking->user_id != $user->id, Response::HTTP_FORBIDDEN, __('unauthorized'));

        if ($booking->isPaid()) {
            $this->updateCardTokenName($confirmBookingPayDto->getTokenName());
            return [
                "success" => true,
                "transaction_status" => "PURCHASE_SUCCESS",
                "message" => __("booking_already_paid")
            ];
        }

        // Check if the booking can be paid for
        abort_if(!$this->canPayBooking($booking), Response::HTTP_BAD_REQUEST, __("cannot_pay"));

        // Prepare DTO for transaction detail retrieval
        $dto = new GetTransactionDetailDTO($confirmBookingPayDto->toArray());
        Log::info("[ConfirmBookingPayService] Retrieving transaction details", $dto->toArray());

        $result = $this->payment->getTransactionDetail($dto);

        // Handle the result of the transaction detail retrieval
        if (!$result->isSuccess()) {
            // Check if the transaction is pending
            if ($result->isPending()) {
                Log::info("[ConfirmBookingPayService] Transaction is pending", [
                    'transaction_id' => $dto->getTransactionId(),
                    'message' => $result->getMessage()
                ]);
                return [
                    "success" => true,
                    "transaction_status" => "PENDING",
                    "message" => $result->getMessage()
                ];
            }
            // Transaction failed
            Log::error("[ConfirmBookingPayService] Transaction failed", [
                'transaction_id' => $dto->getTransactionId(),
                'message' => $result->getMessage()
            ]);
            return [
                "success" => false,
                "transaction_status" => "PURCHASE_FAILURE",
                "message" => $result->getMessage()
            ];
        }

        // Record the order for the successful transaction
        $this->addOrderRecord($booking, $result);

        // Update the booking status to PAID
        $booking->update([
            'status' => BookingStatus::PAID->value
        ]);

        $this->updateCardTokenName($confirmBookingPayDto->getTokenName());

        //notify admin, host and user
        try {
            AfterPayBooking::dispatch($booking);
        }catch (\Exception $exception) {
            Log::error($exception->getMessage(), $exception->getTrace());
        }


        // Return success response
        Log::info("[ConfirmBookingPayService] Payment confirmed successfully", [
            'booking_id' => $booking->id,
            'transaction_id' => $result->getMerchantReferenceId(),
            'amount' => $result->getAmount()
        ]);
        return [
            "success" => true,
            "transaction_status" => "PURCHASE_SUCCESS",
            "message" => $result->getMessage()
        ];
    }

    // Check if the booking can be paid based on its status
    public function canPayBooking($booking)
    {
        return !in_array($booking->status, [
            BookingStatus::CANCEL->value,
            BookingStatus::REJECTED->value,
            BookingStatus::COMPLETED->value,
        ]);
    }

    // Add a record of the transaction order to the database
    private function addOrderRecord(Booking $booking, TransactionDetailResponse $refundResponse)
    {
        try {
            // Create a new order record
            Order::Create([
                'booking_id' => $booking->id,
                'booking_ref' => $booking->booking_ref,
                'transaction_id' => $refundResponse->getMerchantReferenceId(),
                'fort_id' => $refundResponse->getTransactionId(),
                'user_id' => $booking->user_id,
                'amount' => $refundResponse->getAmount(),
                'transaction_type' => 'purchase'
            ]);
        } catch (Exception $exception) {
            // Log any exceptions that occur during order creation
            Log::error("[ConfirmBookingPayService] Failed to create order record", [
                'error' => $exception->getMessage(),
                'trace' => $exception->getTrace()
            ]);
        }
    }

    // Add or Update Card Token Name
    private function updateCardTokenName($cardTokenName)
    {
        if (!$cardTokenName) {
            return;
        }
        try {
            $user = (new GetAuthService())->execute();
            $user->update([
                "card_token_name"    => $cardTokenName
            ]);
        }catch (\Exception $exception) {
            Log::error("[UpdateCardTokenName] " . $exception->getMessage(), $exception->getTrace());
        }
    }
}
