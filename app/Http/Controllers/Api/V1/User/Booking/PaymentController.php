<?php

namespace App\Http\Controllers\Api\V1\User\Booking;

use App\DTOs\User\Booking\ConfirmBookingPayDto;
use App\DTOs\User\Booking\GenerateInitialTokenDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\Booking\ConfirmBookingPayRequest;
use App\Http\Requests\Api\User\Booking\GenerateInitialTokenRequest;
use App\Http\Resources\Api\V1\Guest\Booking\ConfirmBookingPayResource;
use App\Http\Resources\Api\V1\Guest\Booking\InitialPaymentResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Booking\ConfirmBookingPayService;
use App\Services\Booking\GenerateInitialTokenPaymentService;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpFoundation\Response;

class PaymentController extends Controller
{
    private GenerateInitialTokenPaymentService $generateInitialTokenPaymentService;
    private ConfirmBookingPayService $confirmBookingPayService;

    public function __construct(
        GenerateInitialTokenPaymentService $generateInitialTokenPaymentService,
        ConfirmBookingPayService $confirmBookingPayService
    )
    {
        $this->generateInitialTokenPaymentService = $generateInitialTokenPaymentService;
        $this->confirmBookingPayService = $confirmBookingPayService;
    }

    public function pay(GenerateInitialTokenRequest $generateInitialTokenRequest, $bookingId)
    {
        try {
            $dto = new GenerateInitialTokenDto(array_merge($generateInitialTokenRequest->toArray(), ["booking_id" => $bookingId]));
            $result = $this->generateInitialTokenPaymentService->execute($dto);
            if (!$result["success"]) {
                return (new ErrorResponse(($result["message"] ?? __("payment_failed")), null, Response::HTTP_BAD_REQUEST))->toJson();
            }
            return (new DataResponse(new InitialPaymentResource($result["data"])))->toJson();
        }catch (ModelNotFoundException $exception) {
            return (new ErrorResponse(__('not_found'), null, Response::HTTP_NOT_FOUND))->toJson();
        }catch (Exception $exception) {
            $statusCode = method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : Response::HTTP_BAD_REQUEST;
            return (new ErrorResponse($exception->getMessage() ?? __('payment_failed'), null, $statusCode))->toJson();
        }
    }

    public function confirmPay(ConfirmBookingPayRequest $confirmBookingPayRequest, $bookingId)
    {
        try {
            $dto = new ConfirmBookingPayDto(array_merge($confirmBookingPayRequest->validated(), ["booking_id" => $bookingId]));
            $result = $this->confirmBookingPayService->execute($dto);
            if (!$result["success"]) {
                return (new ErrorResponse(($result["message"] ?? __("payment_failed")), null, Response::HTTP_BAD_REQUEST))->toJson();
            }
            return (new DataResponse(new ConfirmBookingPayResource($result), Response::HTTP_OK, $result["message"] ?? null))->toJson();
        }catch (ModelNotFoundException $exception) {
            return (new ErrorResponse(__('not_found'), null, Response::HTTP_NOT_FOUND))->toJson();
        }catch (Exception $exception) {
            $statusCode = method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : Response::HTTP_BAD_REQUEST;
            return (new ErrorResponse($exception->getMessage() ?? __('payment_failed'), null, $statusCode))->toJson();
        }
    }
}
