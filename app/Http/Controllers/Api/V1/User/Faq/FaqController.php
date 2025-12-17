<?php

namespace App\Http\Controllers\Api\V1\User\Faq;

use App\DTOs\User\Faq\GetFaqDTO;
use App\Enum\FaqTypes;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Guest\Faq\AboutUsResource;
use App\Http\Resources\Api\V1\Guest\Faq\FaqResource;
use App\Http\Resources\Api\V1\Guest\Faq\PageResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Faq\GetAboutUsService;
use App\Services\Faq\GetFaqBySlugService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Mockery\Exception;

class FaqController extends Controller
{
    private $getFaqBySlugService;
    private $getAboutUsService;
    public function __construct(
        GetFaqBySlugService $getFaqBySlugService,
        GetAboutUsService  $getAboutUsService
    )
    {
        $this->getFaqBySlugService = $getFaqBySlugService;
        $this->getAboutUsService = $getAboutUsService;
    }

    /**
     * @param  $slug
     * @return JsonResponse
     */
    public function staticPages($slug): JsonResponse
    {
        try {
            $dto = new GetFaqDto(['slug' => $slug]);

            $page = $this->getFaqBySlugService->setDto($dto)->execute();

            return (new DataResponse(['content' =>  PageResource::collection($page->getContent())]))->toJson();
        } catch (Exception $exception) {
            Log::error('get static Pages exception', ['exception' => $exception->getMessage()]);
            return (new ErrorResponse( $exception->getMessage(),  $exception->getCode()))->toJson();
        }
    }

    /**
     * @return JsonResponse
     */
    public function faq(): JsonResponse
    {
        try {
            $dto = new GetFaqDto(['slug' => FaqTypes::FAQ->value]);

            $page = $this->getFaqBySlugService->setDto($dto)->execute();

            return (new DataResponse(['faqs' =>  FaqResource::collection($page->getContent())]))->toJson();
        } catch (Exception $exception) {
            Log::error('get faqs exception', ['exception' => $exception->getMessage()]);
            return (new ErrorResponse( $exception->getMessage(),  $exception->getCode()))->toJson();
        }
    }

    public function aboutUs(): JsonResponse
    {
        try {
            $abouts = $this->getAboutUsService->execute();

            return (new DataResponse(['content' =>  AboutUsResource::collection($abouts)]))->toJson();
        } catch (Exception $exception) {
            Log::error('about us  exception', ['exception' => $exception->getMessage()]);
            return (new ErrorResponse( $exception->getMessage(),  $exception->getCode()))->toJson();
        }
    }

}
