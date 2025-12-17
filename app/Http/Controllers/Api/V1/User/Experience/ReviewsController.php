<?php

namespace App\Http\Controllers\Api\V1\User\Experience;

use App\DTOs\User\Experience\GetExperienceDto;
use App\DTOs\User\Experience\GetReviewsDTO;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Guest\Experience\GetExperienceReviewsCollection;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Experience\GetExperienceReviewsService;
use App\Services\Experience\ShowExperienceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class ReviewsController extends Controller
{
    public ShowExperienceService $showExperienceService;
    public GetExperienceReviewsService $getExperienceReviewsService;

    public function __construct(
        ShowExperienceService       $showExperienceService,
        GetExperienceReviewsService $getExperienceReviewsService
    )
    {
        $this->showExperienceService = $showExperienceService;
        $this->getExperienceReviewsService = $getExperienceReviewsService;
    }


    public function reviews(string $id): JsonResponse
    {
        try {
            $experienceDto = new GetExperienceDTO([]);
            $reviewsDto = new GetReviewsDTO(['paginated' => true]);

            $experience = $this->showExperienceService->setExperienceId($id)->setDto($experienceDto)->execute();
            $reviews = $this->getExperienceReviewsService->setExperienceId($id)->setDto($reviewsDto)->execute();

            return (new DataResponse(new GetExperienceReviewsCollection($experience, $reviews, $reviewsDto->getIsPaginated()), HTTPResponse::HTTP_OK))->toJson();

        } catch (NotFoundHttpException $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse($exception->getMessage(), null, HTTPResponse::HTTP_NOT_FOUND))->toJson();

        } catch (Throwable $exception) {

            Log::error('get Reviews List', ['message' => $exception, 'experience_id' => $id]);
            return (new ErrorResponse(__('something went wrong'), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();

        }
    }
}
