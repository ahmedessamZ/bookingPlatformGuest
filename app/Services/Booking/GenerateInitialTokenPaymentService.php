<?php
// This service class, GenerateInitialTokenPaymentService, is responsible for generating an initial payment token for a booking.
// It interacts with a booking repository to retrieve booking details and a payment interface to request a payment token.
// The execute method checks the booking's existence, user authorization, and status before obtaining the payment token and returning the result.

namespace App\Services\Booking;

use App\Classes\Payment\DTOs\InitialTokenDTO;
use App\DTOs\User\Booking\GenerateInitialTokenDto;
use App\Enum\BookingStatus;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Classes\Payment\PaymentInterface;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class GenerateInitialTokenPaymentService
{
    private BookingRepositoryInterface $bookingRepository;
    private PaymentInterface $payment;

    // Constructor to initialize the booking repository and payment interface
    public function __construct(
        BookingRepositoryInterface $bookingRepository,
        PaymentInterface $payment
    ) {
        $this->bookingRepository = $bookingRepository;
        $this->payment = $payment;
    }

    // Executes the process of generating an initial payment token for a given booking ID
    public function execute(GenerateInitialTokenDto $generateInitialTokenDto)
    {
        // Retrieve the booking details from the repository
        $booking = $this->bookingRepository->find($generateInitialTokenDto->getBookingId());

        // Abort if the booking does not exist
        abort_if(!$booking, Response::HTTP_NOT_FOUND,  __('not_found'));

        // Abort if the user is not authorized to access this booking
        abort_if($booking->user_id != auth()->id(), Response::HTTP_FORBIDDEN, __('unauthorized'));


        // Log user authorization check
        Log::info("[GenerateInitialTokenPaymentService] User authorization check passed", ['user_id' => auth()->id()]);

        // Abort if the booking status is not appropriate for payment
        abort_if(
            !in_array($booking->status, [BookingStatus::NEW->value, BookingStatus::PENDING->value, BookingStatus::ACCEPTED->value]),
            Response::HTTP_BAD_REQUEST,
            __("cannot_paid")
        );

        // Log booking status check
        Log::info("[GenerateInitialTokenPaymentService] Booking status is valid for payment", ['booking_id' => $generateInitialTokenDto->getBookingId(), 'status' => $booking->status]);

        // Set merchant ref
        $generateInitialTokenDto->setMerchantReference($booking->booking_ref);

        // Get the initial payment token for the booking
        $result = $this->getInitialToken($generateInitialTokenDto);

        // Log the result of the initial token retrieval
        Log::info("[GenerateInitialTokenPaymentService] Initial payment token retrieved", [
            'success' => $result->isSuccess(),
            'payment_token' => $result->getSdkToken(),
            "merchant_reference"=> $generateInitialTokenDto->getMerchantReferenceId()
        ]);

        // Return the response with success status and payment details
        return [
            "success"    => $result->isSuccess(),
            "message"    => __("payment_failed"),
            "data"       => [
                "id"                => $booking->id,
                "price"             => $booking->total_price,
                "payment_token"     => $result->getSdkToken(),
                "merchant_reference"=> $generateInitialTokenDto->getMerchantReferenceId(),
                'token_name'        => $booking->user->getTokenName()
            ]
        ];
    }

    // Fetches the initial payment token using the payment interface
    public function getInitialToken(GenerateInitialTokenDto $generateInitialTokenDto)
    {
        return $this->payment->initialToken(new InitialTokenDTO($generateInitialTokenDto->toArray()));
    }
}
