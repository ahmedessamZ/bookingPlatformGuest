<?php

namespace App\Http\Controllers\Api\V1\Host\Experience;

use App\DTOs\User\Experience\GetCategoryDto;
use App\DTOs\User\Experience\GetExperienceDto;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Host\Experience\GetHomeCollection;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Booking\GetHostStatisticsService;
use App\Services\Experience\GetCategoriesService;
use App\Services\Experience\GetFeaturedExperiencesService;
use App\Services\Experience\GetHostPendingExperiencesService;
use App\Services\Experience\GetTopRatedExperiencesService;
use App\Services\Experience\HasNotificationsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class HomeController extends Controller
{
    public GetHostStatisticsService $getHostStatisticsService;
    public HasNotificationsService $hasNotificationsService;
    public GetHostPendingExperiencesService $getHostPendingExperiencesService;

    public function __construct(
        GetHostStatisticsService $getHostStatisticsService,
        HasNotificationsService  $hasNotificationsService,
        GetHostPendingExperiencesService  $getHostPendingExperiencesService
    )
    {
        $this->getHostStatisticsService = $getHostStatisticsService;
        $this->hasNotificationsService = $hasNotificationsService;
        $this->getHostPendingExperiencesService = $getHostPendingExperiencesService;
    }

    /**
     * @param $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $statistics = $this->getHostStatisticsService->setUser($request->user())->execute();
            $pendingBookings = $this->getHostPendingExperiencesService->setUser($request->user())->execute();
            $hasNotifications = $this->hasNotificationsService->execute();

            return (new DataResponse(new GetHomeCollection(statistics:$statistics, pendingBookings: $pendingBookings,hasNotifications: $hasNotifications , paginated: true)))->toJson();

        } catch (Throwable $exception) {

            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
