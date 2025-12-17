<?php

namespace App\Http\Controllers\Api\V1\Host\Faq;

use App\DTOs\Host\Faq\GetFaqDTO;
use App\Enum\FaqTypes;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Host\Faq\AboutUsResource;
use App\Http\Resources\Api\V1\Host\Faq\PageResource;
use App\Http\Resources\Api\V1\Host\Faq\FaqResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Faq\GetAboutUsService;
use App\Services\Faq\GetFaqBySlugHostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Mockery\Exception;

class FaqController extends Controller
{
    private $getFaqBySlugHostService;
    private $getAboutUsService;

    public function __construct(
        GetFaqBySlugHostService $getFaqBySlugHostService,
        GetAboutUsService  $getAboutUsService
    )
    {
        $this->getFaqBySlugHostService = $getFaqBySlugHostService;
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

            $page = $this->getFaqBySlugHostService->setDto($dto)->execute();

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

            $page = $this->getFaqBySlugHostService->setDto($dto)->execute();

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
