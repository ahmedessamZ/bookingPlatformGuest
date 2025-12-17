<?php

namespace App\Http\Controllers\Api\V1\User\Upload;


use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\Upload\UploadFileRequest;
use App\Http\Resources\Api\V1\Guest\Upload\FileResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Upload\UploadService;
use Exception;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;

class UploadsController extends Controller
{
    public function __construct(private UploadService $uploadService)
    {

    }

    public function store(UploadFileRequest $uploadFileRequest)
    {
        try {
            $result = $this->uploadService->execute($uploadFileRequest->file("file"));
            return (new DataResponse(new FileResource($result)))->toJson();
        } catch (Exception $th) {
            Log::error('error in get Profile', ['error' => $th]);
            return (new ErrorResponse($th->getMessage(), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }
    }

}
