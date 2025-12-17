<?php

namespace App\Http\Controllers\Api\V1\User\Experience;

use App\DTOs\User\Experience\GetCategoryDto;
use App\Enum\NumberPeopleTypes;
use App\Enum\PreferredTime;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Guest\Experience\GetFilterLookupCollection;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Experience\GetCategoriesService;
use App\Services\Experience\GetRangePriceExperienceService;
use App\Services\Geography\GetCitiesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;
use Throwable;

class FilterLookupController extends Controller
{
    public GetCategoriesService $getCategoriesService;
    public GetCitiesService  $getCitiesService;
    public GetRangePriceExperienceService  $getRangePriceExperienceService;

    public function __construct(GetCategoriesService $getCategoriesService,
    GetCitiesService  $getCitiesService,
    GetRangePriceExperienceService  $getRangePriceExperienceService
    )
    {
        $this->getCategoriesService = $getCategoriesService;
        $this->getCitiesService = $getCitiesService;
        $this->getRangePriceExperienceService = $getRangePriceExperienceService;

    }

    /**
     * @param $request
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        try {
            $number_people = NumberPeopleTypes::cases();
            $preferred_time = PreferredTime::cases();

            $dto = new GetCategoryDTO($request->all());
            $categories = $this->getCategoriesService->setDto($dto)->execute();

            $this->getCitiesService->execute();
            $cities = $this->getCitiesService->getCities();

            $max_price = $this->getRangePriceExperienceService->getMax();
            $min_price = $this->getRangePriceExperienceService->getMin();

            return (new DataResponse(new GetFilterLookupCollection($categories,$cities,$max_price,$min_price,$number_people,$preferred_time)))->toJson();
        } catch (Throwable $exception) {
            Log::error('error', ['message' => $exception]);
            return (new ErrorResponse(__('something went wrong'), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }
    }

}
