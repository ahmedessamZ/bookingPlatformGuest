<?php

namespace App\Http\Controllers\Api\V1\User\Booking;

use App\DTOs\User\Booking\ApplyPromoCodeDto;
use App\DTOs\User\Booking\CancelBookingDto;
use App\DTOs\User\Booking\GenerateInitialTokenDto;
use App\DTOs\User\Booking\GetBookingDatesDto;
use App\DTOs\User\Booking\GetBookingDetailsDto;
use App\DTOs\User\Booking\GetBookingHistoryDto;
use App\DTOs\User\Booking\StoreBookingtDto;
use App\Enum\ExperienceType;
use App\Exceptions\PromoCodeException;
use App\Exceptions\RefundException;
use App\Filters\BookingFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\Booking\ApplyPromoCodeRequest;
use App\Http\Requests\Api\User\Booking\CancelBookingRequest;
use App\Http\Requests\Api\User\Booking\GetAvailableDatesRequest;
use App\Http\Requests\Api\User\Booking\GetBookingHistoryRequest;
use App\Http\Requests\Api\User\Booking\StoreBookingRequest;
use App\Http\Resources\Api\V1\Guest\Booking\AvailableBookingDateResource;
use App\Http\Resources\Api\V1\Guest\Booking\GetBookingCancelMessageResource;
use App\Http\Resources\Api\V1\Guest\Booking\GetBookingHistoryCollection;
use App\Http\Resources\Api\V1\Guest\Booking\ShowBookingDetailsResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Booking\CancelBookingService;
use App\Services\Booking\DiscountPriceCalculatorService;
use App\Services\Booking\GenerateInitialTokenPaymentService;
use App\Services\Booking\GetBookingDetailsService;
use App\Services\Booking\GetBookingHistoryService;
use App\Services\Booking\StoreBookingService;
use App\Services\Experience\GetExperienceByIdService;
use App\Services\Experience\GetExperienceDatesService;
use App\Services\User\GetAuthService;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class BookingController extends Controller
{
    private GetExperienceDatesService $getExperienceDatesService;
    private DiscountPriceCalculatorService $discountPriceCalculatorService;
    private GetExperienceByIdService $getExperienceByIdService;
    private GetBookingDetailsService $getBookingDetailsService;
    private GetBookingHistoryService $getBookingHistoryService;
    private StoreBookingService $storeBookingService;

    private CancelBookingService $cancelBookingService;
    private GenerateInitialTokenPaymentService $generateInitialTokenPaymentService;

    public function __construct(
        GetExperienceDatesService $getExperienceDatesService,
        DiscountPriceCalculatorService $discountPriceCalculatorService,
        GetExperienceByIdService $getExperienceByIdService,
        GetBookingDetailsService $getBookingDetailsService,
        GetBookingHistoryService $getBookingHistoryService,
        StoreBookingService  $storeBookingService,
        CancelBookingService $cancelBookingService,
        GenerateInitialTokenPaymentService $generateInitialTokenPaymentService
    )
    {
        $this->getExperienceDatesService = $getExperienceDatesService;
        $this->discountPriceCalculatorService = $discountPriceCalculatorService;
        $this->getExperienceByIdService = $getExperienceByIdService;
        $this->getBookingDetailsService = $getBookingDetailsService;
        $this->getBookingHistoryService = $getBookingHistoryService;
        $this->storeBookingService = $storeBookingService;
        $this->cancelBookingService = $cancelBookingService;
        $this->generateInitialTokenPaymentService = $generateInitialTokenPaymentService;
    }

    public function getAvailableDates(GetAvailableDatesRequest $request): JsonResponse
    {
        try {
            $dto = new GetBookingDatesDto($request->all());
            $dates = $this->getExperienceDatesService->setDto($dto)->execute();
            $type = $dto->getType();
            if (!$type) {
                $experience = $this->getExperienceByIdService->setExperienceId($dto->getExperienceId())->execute();
                $type = ExperienceType::getType($experience->is_full_day_enabled, $experience->is_day_use_enabled);
            }
            $priceUnit =   __('per night');
            if ($type == ExperienceType::EXPERIENCE->value) {
                $priceUnit =  __('per person');
            }
            return (new DataResponse(['dates' => AvailableBookingDateResource::collection($dates), "price_unit" => $priceUnit]))->toJson();
        } catch (Exception $exception) {
            Log::error('error', ['message' => $exception]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }

    }

    public function applyPromoCode(ApplyPromoCodeRequest $request): JsonResponse
    {
        try {

            $dto = new ApplyPromoCodeDto($request->all());
            $experience = $this->getExperienceByIdService->setExperienceId($dto->getExperienceId())->execute();

            $calculation = $this->discountPriceCalculatorService->setDto($dto)->setExperience($experience)->execute();
            return (new DataResponse($calculation))->toJson();

        } catch (PromoCodeException $exception) {

            Log::error('error', ['PromoCode In-Valid Exception' => $exception]);
            return (new ErrorResponse($exception->getMessage(), null, Response::HTTP_BAD_REQUEST))->toJson();

        } catch (Exception $exception) {

            Log::error('error', ['message' => $exception]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }

    }

    public function getBookingDetails(Request $request, string $id): JsonResponse
    {
        try {
            $dto = new GetBookingDetailsDto($request->all());

            $booking = $this->getBookingDetailsService->setDto($dto)->setBookingId($id)->execute();

            return (new DataResponse(new ShowBookingDetailsResource($booking)))->toJson();

        }catch (NotFoundHttpException $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse($exception->getMessage(), null, Response::HTTP_NOT_FOUND))->toJson();
        }
        catch (\Exception $exception) {

            Log::error('error', ['message' => $exception]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();

        }
    }

    public function getBookingHistory(GetBookingHistoryRequest $request): JsonResponse
    {
        try {
            $request->merge(['paginated' => true]);

            $dto = new GetBookingHistoryDto($request->all());
            $filters = new BookingFilters(request());

            $booking = $this->getBookingHistoryService->setDto($dto)->setFilters($filters)->execute();

            return (new DataResponse(new GetBookingHistoryCollection($booking, $dto->getIsPaginated())))->toJson();

        }
        catch (NotFoundHttpException $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse($exception->getMessage(), null, Response::HTTP_NOT_FOUND))->toJson();
        }
        catch (\Exception $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();

        }
    }

    public function storeBooking(StoreBookingRequest $request): JsonResponse
    {
        try {
            $dto = new StoreBookingtDto($request->all());
            $user = (new GetAuthService())->execute();
            $experience = $this->getExperienceByIdService->setExperienceId($dto->getExperienceId())->execute();
            $booking = $this->storeBookingService->setDto($dto)->setExperience($experience)->execute();

            $paymentToken = null;
            $merchantReference = null;
            if ($user->isUser() || $user->isHost()) {
                $initialTokenDto = new GenerateInitialTokenDto(["booking_id" => $booking->getBookingId(), "device_id" => $dto->getDeviceId(), "merchant_reference" => $booking->getBookingRef()]);
                $result = $this->generateInitialTokenPaymentService->getInitialToken($initialTokenDto);
                Log::info("[BookingController] Initial payment token retrieved", [
                    'success'       => $result->isSuccess(),
                    'payment_token' => $result->getSdkToken(),
                    "data"          => $result->getData()
                ]);
                if ($result->isSuccess()) {
                    $paymentToken = $result->getSdkToken();
                    $merchantReference = $initialTokenDto->getMerchantReferenceId();
                }
            }

            return (new DataResponse([
                'id' => $booking->getBookingId(),
                'price' => $booking->getTotalPrice(),
                'payment_token' => $paymentToken,
                'merchant_reference' => $merchantReference,
                'token_name' => $user->getTokenName()
            ]))->toJson();

        } catch (PromoCodeException $exception) {
            Log::error('PromoCodeException ERROR', ['PromoCode In-Valid Exception' => $exception]);
            return (new ErrorResponse($exception->getMessage(), null, Response::HTTP_BAD_REQUEST))->toJson();

        } catch (InvalidArgumentException $exception) {
            Log::error('InvalidArgumentException ERROR', ['Validation Booking Exception' => $exception]);
            return (new ErrorResponse($exception->getMessage(), null, Response::HTTP_BAD_REQUEST))->toJson();

        } catch (Exception|Throwable $exception) {
            Log::error('Exception|Throwable ERROR', ['message' => $exception->getMessage(), 'exception' => $exception->getTrace()]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();

        }
    }

    // This method handles the cancellation of a booking.
    // It takes a CancelBookingRequest and a booking ID as parameters.
    public function cancelBooking(CancelBookingRequest $cancelBookingRequest, $bookingId)
    {
        try {
            // Create a Data Transfer Object (DTO) for cancellation using the request data and booking ID.
            $dto = new CancelBookingDto(array_merge(["booking_id" => $bookingId], $cancelBookingRequest->all()));

            // Attempt to execute the cancellation through the cancelBookingService.
            $result = $this->cancelBookingService->execute($dto);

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
        } catch (Exception $exception) {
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

    // This method to return the cancellation message of a booking.
    // It takes a Request and a booking ID as parameters.
    public function cancelMessage(Request $request, $bookingId)
    {
        try {
            $dto = new GetBookingDetailsDto($request->all());
            $booking = $this->getBookingDetailsService->setDto($dto)->setBookingId($bookingId)->execute();
            return (new DataResponse(new GetBookingCancelMessageResource($booking)))->toJson();
        } catch (ModelNotFoundException $exception) {
            // Handle case where the booking was not found.
            return (new ErrorResponse(
                __('not_found'),
                null,
                Response::HTTP_NOT_FOUND
            ))->toJson();
        } catch (Exception $exception) {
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
