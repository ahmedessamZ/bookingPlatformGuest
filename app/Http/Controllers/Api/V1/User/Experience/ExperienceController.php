<?php

namespace App\Http\Controllers\Api\V1\User\Experience;

use App\DTOs\User\Experience\GetExperienceDto;
use App\Filters\ExperienceFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\Experience\GetExperiencesRequest;
use App\Http\Requests\Api\User\Experience\ShowExperienceRequest;
use App\Http\Resources\Api\V1\Guest\Experience\GetExperienceCollection;
use App\Http\Resources\Api\V1\Guest\Experience\GetExperienceDetailsCollection;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Experience\AddExperienceToViewedService;
use App\Services\Experience\GetExperienceReviewsService;
use App\Services\Experience\GetExperiencesService;
use App\Services\Experience\GetSuggestedExperiencesService;
use App\Services\Experience\ShowExperienceService;
use App\Services\Experience\UpdateExperienceFavouriteService;
use App\Services\User\GetAuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class ExperienceController extends Controller
{
    public ShowExperienceService $showExperienceService;
    public GetExperiencesService $getExperiencesService;
    public UpdateExperienceFavouriteService $updateExperienceFavouriteService;
    public GetSuggestedExperiencesService $getSuggestedExperiencesService;
    public GetExperienceReviewsService $getExperienceReviewsService;
    private AddExperienceToViewedService $addExperienceToViewedService;

    public function __construct(
        ShowExperienceService            $showExperienceService,
        GetExperiencesService            $getExperiencesService,
        GetSuggestedExperiencesService   $getSuggestedExperiencesService,
        UpdateExperienceFavouriteService $updateExperienceFavouriteService,
        GetExperienceReviewsService      $getExperienceReviewsService,
        AddExperienceToViewedService     $addExperienceToViewedService
    )
    {
        $this->showExperienceService = $showExperienceService;
        $this->getExperiencesService = $getExperiencesService;
        $this->getSuggestedExperiencesService = $getSuggestedExperiencesService;
        $this->updateExperienceFavouriteService = $updateExperienceFavouriteService;
        $this->getExperienceReviewsService = $getExperienceReviewsService;
        $this->addExperienceToViewedService = $addExperienceToViewedService;
    }

    /**
     * @param $request
     * @return JsonResponse
     */
    public function index(GetExperiencesRequest $request): JsonResponse
    {
        try {
            $request->merge(['paginated' => true]);
            $experienceDto = new GetExperienceDTO($request->only('paginated', 'filters', 'category_id', 'type', 'search', 'limit', 'sort'));
            $filters = new ExperienceFilters($request);

            $experiences = $this->getExperiencesService->setFilters($filters)->setDto($experienceDto)->execute();
            return (new DataResponse(new GetExperienceCollection($experiences, $experienceDto->getIsPaginated())))->toJson();
        } catch (Throwable $exception) {

            Log::error('error', ['message' => $exception]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }

    public function show(ShowExperienceRequest $request, string $id): JsonResponse
    {
        try {
            $experienceDto = new GetExperienceDTO($request->only('type'));

            $experience = $this->showExperienceService->setExperienceId($id)->setDto($experienceDto)->execute();
            $suggested_experiences = $this->getSuggestedExperiencesService->setExperienceId($id)->execute();
            $user = (new GetAuthService())->execute();
            if ($user) {
                $this->addExperienceToViewedService->setExperienceId($id)->execute();
            }

            return (new DataResponse(new GetExperienceDetailsCollection($experience, $suggested_experiences)))->toJson();
        } catch (NotFoundHttpException $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse($exception->getMessage(), null, Response::HTTP_NOT_FOUND))->toJson();
        } catch (\Exception|Throwable $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
