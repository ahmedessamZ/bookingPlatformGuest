<?php

namespace App\Http\Controllers\Api\V1\User\Experience;

use App\DTOs\User\Experience\GetCategoryDto;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Guest\Experience\GetCategoryCollection;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Experience\GetCategoriesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class CategoryController extends Controller
{
    public GetCategoriesService $getCategoriesService;

    public function __construct(GetCategoriesService $getCategoriesService)
    {
        $this->getCategoriesService = $getCategoriesService;
    }

    /**
     * @param $request
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        try {
            $request->merge(['paginated'=>true]);
            $dto = new GetCategoryDTO($request->all());
            $categories = $this->getCategoriesService->setDto($dto)->execute();

            return (new DataResponse(new GetCategoryCollection($categories, $dto->getIsPaginated())))->toJson();
        } catch (Throwable $exception) {

            Log::error('error', ['message' => $exception]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
