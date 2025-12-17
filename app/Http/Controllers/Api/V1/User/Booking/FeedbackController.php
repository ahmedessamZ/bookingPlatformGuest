<?php

namespace App\Http\Controllers\Api\V1\User\Booking;

use App\DTOs\User\Booking\CreateBookingFeedBackQuestionsDto;
use App\DTOs\User\Booking\GetBookingFeedBackQuestionsDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\Booking\SubmitFeedbackRequest;
use App\Http\Resources\Api\V1\Guest\Booking\GetFeedBackQuestionsResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Feedback\CreateBookingFeedbackQuestionsService;
use App\Services\Feedback\GetBookingFeedbackQuestionsService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FeedbackController extends Controller
{
    private GetBookingFeedbackQuestionsService $getBookingFeedbackQuestionsService;
    private CreateBookingFeedbackQuestionsService $createBookingFeedbackQuestionsService;


    public function __construct(
        GetBookingFeedbackQuestionsService    $getBookingFeedbackQuestionsService,
        CreateBookingFeedbackQuestionsService $createBookingFeedbackQuestionsService
    )
    {
        $this->getBookingFeedbackQuestionsService = $getBookingFeedbackQuestionsService;
        $this->createBookingFeedbackQuestionsService = $createBookingFeedbackQuestionsService;
    }


    public function getFeedbackQuestions(Request $request, string $booking_id): JsonResponse
    {

        try {
            $dto = new GetBookingFeedBackQuestionsDto($request->all());
            $questions = $this->getBookingFeedbackQuestionsService->setDto($dto)->setBookingId($booking_id)->execute();

            return (new DataResponse(['questions' => GetFeedBackQuestionsResource::collection($questions)]))->toJson();
        } catch (NotFoundHttpException $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse($exception->getMessage(), null, Response::HTTP_NOT_FOUND))->toJson();
        } catch (Exception $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }


    public function submitFeedback(SubmitFeedbackRequest $request, string $booking_id): JsonResponse
    {
        try {
            DB::beginTransaction();

            $dto = new CreateBookingFeedBackQuestionsDto($request->all());
            $this->createBookingFeedbackQuestionsService->setDto($dto)->setBookingId($booking_id)->execute();

            DB::commit();
            return (new DataResponse(null, Response::HTTP_OK, __('feedback added successfully')))->toJson();
        } catch (NotFoundHttpException $exception) {
            DB::rollBack();
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse($exception->getMessage(), null, Response::HTTP_NOT_FOUND))->toJson();
        } catch (Exception $exception) {
            DB::rollBack();
            Log::error('error', ['message' => $exception]);

            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
