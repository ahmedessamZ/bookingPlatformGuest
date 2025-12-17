<?php

namespace App\Http\Controllers\Api\V1\Host\Booking;

use App\DTOs\Host\Booking\BookingListDto;
use App\DTOs\Host\Booking\RejectBookingDto;
use App\Exceptions\RefundException;
use App\Filters\HostBookingFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Host\Booking\BookingListRequest;
use App\Http\Requests\Api\Host\Booking\RejectBookingRequest;
use App\Http\Resources\Api\V1\Host\Booking\BookingCancelMessageResource;
use App\Http\Resources\Api\V1\Host\Booking\BookingListCollection;
use App\Http\Resources\Api\V1\Host\Booking\ShowBookingResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Models\Booking;
use App\Services\Booking\HostCancelBookingService;
use App\Services\Booking\ApproveBookingService;
use App\Services\Booking\HostGetBookingDetailsService;
use App\Services\Booking\HostBookingListService;
use App\Services\Booking\RejectBookingService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class BookingController extends Controller
{
    private HostGetBookingDetailsService $getBookingDetailsService;
    private HostBookingListService $hostBookingListService;
    private RejectBookingService $rejectBookingService;
    private HostCancelBookingService $hostCancelBookingService;
    private ApproveBookingService $approveBookingService;

    public function __construct(
        HostGetBookingDetailsService $getBookingDetailsService,
        HostBookingListService $hostBookingListService,
        RejectBookingService $rejectBookingService,
        HostCancelBookingService $hostCancelBookingService,
        ApproveBookingService $approveBookingService,
    )
    {
        $this->getBookingDetailsService = $getBookingDetailsService;
        $this->hostBookingListService = $hostBookingListService;
        $this->rejectBookingService = $rejectBookingService;
        $this->hostCancelBookingService = $hostCancelBookingService;
        $this->approveBookingService = $approveBookingService;
    }

    public function show(Request $request, string $id): JsonResponse
    {
        try {
            $booking = $this->getBookingDetailsService->setBookingId($id)->execute();
            return (new DataResponse(new ShowBookingResource($booking)))->toJson();
        } catch (NotFoundHttpException $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse($exception->getMessage(), null, Response::HTTP_NOT_FOUND))->toJson();
        } catch (\Exception $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }

    public function index(BookingListRequest $request): JsonResponse
    {
        try {
            $dto = new BookingListDto($request->all());
            $filters = new HostBookingFilters($request);
            $booking = $this->hostBookingListService->setDto($dto)->setFilters($filters)->execute();
            return (new DataResponse(new BookingListCollection($booking)))->toJson();
        } catch (NotFoundHttpException $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse($exception->getMessage(), null, Response::HTTP_NOT_FOUND))->toJson();
        } catch (\Exception $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }

    // This method to return the cancellation message of a booking.
    // It takes a Request and a booking ID as parameters.
    public function cancelMessage(Request $request, $bookingId)
    {
        try {
            $booking = $this->getBookingDetailsService->setBookingId($bookingId)->execute();
            return (new DataResponse(new BookingCancelMessageResource($booking)))->toJson();
        } catch (ModelNotFoundException $exception) {
            // Handle case where the booking was not found.
            return (new ErrorResponse(
                __('not_found'),
                null,
                Response::HTTP_NOT_FOUND
            ))->toJson();
        } catch (\Exception $exception) {
            $statusCode = method_exists($exception, 'getStatusCode') ?
                $exception->getStatusCode() :
                Response::HTTP_BAD_REQUEST;
            return (new ErrorResponse(
                $exception->getMessage() ?? __('payment_failed'),
                null,
                $statusCode
            ))->toJson();
        }
    }

    /**
     * Approve a booking request.
     *
     * @param Request $request HTTP request containing authenticated user
     * @param Booking $booking Booking model to approve
     * @return JsonResponse
     * @throws \Exception If approval or notification fails
     *
     * @example Success: {"success": true, "message": "Booking Approved Successfully"}
     * @example Error: {"success": false, "message": "something went wrong"}
     */
    public function approve(Request $request, Booking $booking): JsonResponse
    {
        try {
            $this->approveBookingService->setUser($request->user('api'))->setBooking($booking)->execute();

            return (new DataResponse(message: __('Booking Approved Successfully')))->toJson();
        }catch (\Exception $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }


    // This method handles the cancellation of a booking.
    // It takes a CancelBookingRequest and a booking ID as parameters.
    public function rejectBooking(RejectBookingRequest $rejectBookingRequest, $bookingId)
    {
        try {
            // Create a Data Transfer Object (DTO) for cancellation using the request data and booking ID.
            $dto = new RejectBookingDto(array_merge(["booking_id" => $bookingId], $rejectBookingRequest->all()));

            // Attempt to execute the cancellation through the cancelBookingService.
            $result = $this->rejectBookingService->execute($dto);

            // Check if the cancellation was unsuccessful.
            if (!$result["success"]) {
                // Return an error response if the cancellation failed.
                return (new ErrorResponse(
                    ($result["message"] ?? __("payment_failed")),
                    null,
                    Response::HTTP_BAD_REQUEST
                ))->toJson();
            }

            // Return a successful response with the initial payment resource.
            return (new DataResponse([], HTTPResponse::HTTP_OK, $result["message"]))->toJson();
        } catch (ModelNotFoundException $exception) {
            // Handle case where the booking was not found.
            return (new ErrorResponse(
                __('not_found'),
                null,
                Response::HTTP_NOT_FOUND
            ))->toJson();
        } catch (RefundException $exception) {
            // Handle case where the booking was not found.
            return (new ErrorResponse(
                __("refund_failed", ['message' => $exception->getMessage()]),
                null,
                Response::HTTP_BAD_REQUEST
            ))->toJson();
        } catch (\Exception $exception) {
            // Handle any other exceptions that may occur.
            // Determine the appropriate status code for the error response.
            $statusCode = method_exists($exception, 'getStatusCode') ?
                $exception->getStatusCode() :
                Response::HTTP_BAD_REQUEST;

            return (new ErrorResponse(
                $exception->getMessage() ?? __('payment_failed'),
                null,
                $statusCode
            ))->toJson();
        }
    }

       // This method handles the cancellation of a booking.
    // It takes a CancelBookingRequest and a booking ID as parameters.
    public function cancelBooking(RejectBookingRequest $rejectBookingRequest, $bookingId)
    {
        try {
            // Create a Data Transfer Object (DTO) for cancellation using the request data and booking ID.
            $dto = new RejectBookingDto(array_merge(["booking_id" => $bookingId], $rejectBookingRequest->all()));

            // Attempt to execute the cancellation through the cancelBookingService.
            $result = $this->hostCancelBookingService->execute($dto);

            // Check if the cancellation was unsuccessful.
            if (!$result["success"]) {
                // Return an error response if the cancellation failed.
                return (new ErrorResponse(
                    ($result["message"] ?? __("payment_failed")),
                    null,
                    Response::HTTP_BAD_REQUEST
                ))->toJson();
            }

            // Return a successful response with the initial payment resource.
            return (new DataResponse([], HTTPResponse::HTTP_OK, $result["message"]))->toJson();
        } catch (ModelNotFoundException $exception) {
            // Handle case where the booking was not found.
            return (new ErrorResponse(
                __('not_found'),
                null,
                Response::HTTP_NOT_FOUND
            ))->toJson();
        } catch (RefundException $exception) {
            // Handle case where the booking was not found.
            return (new ErrorResponse(
                __("refund_failed", ['message' => $exception->getMessage()]),
                null,
                Response::HTTP_BAD_REQUEST
            ))->toJson();
        } catch (\Exception $exception) {
            // Handle any other exceptions that may occur.
            // Determine the appropriate status code for the error response.
            $statusCode = method_exists($exception, 'getStatusCode') ?
                $exception->getStatusCode() :
                Response::HTTP_BAD_REQUEST;

            return (new ErrorResponse(
                $exception->getMessage() ?? __('payment_failed'),
                null,
                $statusCode
            ))->toJson();
        }
    }
}
