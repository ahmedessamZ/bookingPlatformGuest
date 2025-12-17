<?php

namespace App\Http\Controllers\Api\V1\User\Experience;

use App\DTOs\User\Experience\UpdateExperienceFavouriteDTO;
use App\Http\Requests\Api\User\Experience\UpdateFavouriteRequest;
use App\Services\Experience\UpdateExperienceFavouriteService;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;
use Throwable;

class FavoriteController extends Controller
{
    public UpdateExperienceFavouriteService $updateExperienceFavouriteService;

    public function __construct(
        UpdateExperienceFavouriteService $updateExperienceFavouriteService
    )
    {
        $this->updateExperienceFavouriteService = $updateExperienceFavouriteService;
    }


    public function favorite(UpdateFavouriteRequest $request, string $experience_id): JsonResponse
    {
        try {
            $data['experience_id'] = $experience_id;
            $data['is_favorite'] = $request->is_favorite;

            $dto = new UpdateExperienceFavouriteDTO($data);
            $status = $this->updateExperienceFavouriteService->setDTO($dto)->execute();
            if ($status) {
                $message = __('Added to Wishlist');
            } else
                $message = __('Removed from Wishlist');

            return (new DataResponse(null, HTTPResponse::HTTP_OK, $message))->toJson();
        } catch (Throwable $exception) {

            Log::error('error', ['message' => $exception]);
            return (new ErrorResponse(__('Failed to add to Wishlist. Please try again.'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
