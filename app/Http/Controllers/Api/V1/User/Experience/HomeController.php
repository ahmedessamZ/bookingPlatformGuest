<?php

namespace App\Http\Controllers\Api\V1\User\Experience;

use App\DTOs\User\Experience\GetCategoryDto;
use App\DTOs\User\Experience\GetExperienceDto;
use App\Filters\ExperienceFilters;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Guest\Experience\GetHomeCollection;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Experience\GetCategoriesService;
use App\Services\Experience\GetExperiencesService;
use App\Services\Experience\GetFeaturedExperiencesService;
use App\Services\Experience\GetTopRatedExperiencesService;
use App\Services\Experience\HasNotificationsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class HomeController extends Controller
{
    const HOME_LIMIT = 3;
    const HOME_CATEGORY_LIMIT = 5;
    public GetCategoriesService $getCategoriesService;
    public GetTopRatedExperiencesService $getTopRatedExperiencesService;
    public GetFeaturedExperiencesService $getFeaturedExperiencesService;
    public HasNotificationsService $hasNotificationsService;

    public GetExperiencesService $getExperiencesService;

    public function __construct(
        GetCategoriesService          $getCategoriesService,
        GetTopRatedExperiencesService $getTopRatedExperiencesService,
        GetFeaturedExperiencesService $getFeaturedExperiencesService,
        HasNotificationsService       $hasNotificationsService,
        GetExperiencesService $getExperiencesService,
    )
    {
        $this->getCategoriesService = $getCategoriesService;
        $this->getFeaturedExperiencesService = $getFeaturedExperiencesService;
        $this->getTopRatedExperiencesService = $getTopRatedExperiencesService;
        $this->hasNotificationsService = $hasNotificationsService;
        $this->getExperiencesService = $getExperiencesService;
    }

    /**
     * @param $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $request->merge(['limit' => self::HOME_LIMIT, 'currency'=> $request->header('Accept-Currency')]);
            $categoriesDto = new GetCategoryDTO(array_merge($request->all(), ["limit" => self::HOME_CATEGORY_LIMIT]));
            $categories = $this->getCategoriesService->setDto($categoriesDto)->execute();

            $experienceDto = new GetExperienceDTO($request->only('limit', 'type', 'currency'));
            $topRatedExperiences = $this->getTopRatedExperiencesService->setDto($experienceDto)->execute();
            $featuredExperiences = $this->getFeaturedExperiencesService->setDto($experienceDto)->execute();
            $hasNotifications = $this->hasNotificationsService->execute();

            $filters = new ExperienceFilters($request);
            $experiences = $this->getExperiencesService->setFilters($filters)->setDto(new GetExperienceDTO(["limit" => 3, "paginated" => false]))->execute();
            return (new DataResponse(new GetHomeCollection($categories, $topRatedExperiences,$featuredExperiences , $hasNotifications, $experiences)))->toJson();
        } catch (Throwable $exception) {

            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
