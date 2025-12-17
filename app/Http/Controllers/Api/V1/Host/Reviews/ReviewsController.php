<?php

namespace App\Http\Controllers\Api\V1\Host\Reviews;

use App\DTOs\Host\Profile\UpdateBankInformationDTO;
use App\DTOs\Host\Reviews\GetHostReviewsDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Host\Profile\UpdateBankInformationRequest;
use App\Http\Resources\Api\V1\Host\Profile\HostResource;
use App\Http\Resources\Api\V1\Host\Reviews\HostReviewsResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Reviews\GetHostReviewsService;
use App\Services\User\GetAuthService;
use App\Services\User\UpdateBankInformationService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ReviewsController extends Controller
{
    public function __construct(
        private GetHostReviewsService $getHostReviewsService,
    )
    {
    }

    public function getReviews(Request $request): JsonResponse
    {
        try {
            $dto = new GetHostReviewsDto($request->all());
            $host = (new GetAuthService())->execute();
            $reviews = $this->getHostReviewsService->setDto($dto)->setHost($host)->execute();

            return (new DataResponse(( HostReviewsResource::collection($reviews))))->toJson();
        } catch (Exception $e) {
            Log::error(__CLASS__ . " | " . $e->getMessage(), $e->getTrace());
            return (new ErrorResponse(__('something went wrong'), null, \Symfony\Component\HttpFoundation\Response::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
