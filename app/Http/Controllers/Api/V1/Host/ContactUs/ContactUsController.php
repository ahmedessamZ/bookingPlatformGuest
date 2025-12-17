<?php

namespace App\Http\Controllers\Api\V1\Host\ContactUs;


use App\DTOs\Host\ContactUs\StoreContactUsDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Host\ContactUs\SaveMessageRequest;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\ContactUs\StoreContactUsService;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;

class ContactUsController extends Controller
{
    public StoreContactUsService $storeContactUsService;

    public function __construct(StoreContactUsService $storeContactUsService)
    {
        $this->storeContactUsService = $storeContactUsService;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  SaveMessageRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(SaveMessageRequest $request)
    {
        try {
            $dto = new StoreContactUsDTO($request->all());
            $this->storeContactUsService->setDTO($dto)->execute();
            return (new DataResponse(null, HTTPResponse::HTTP_OK, __('sent successfully')))->toJson();
        } catch (\Throwable $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse(__('something went wrong'), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
