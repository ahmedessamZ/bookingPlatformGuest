<?php

namespace App\Services\Response;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class WebSuccessResponse
{
    public function __construct(
        protected ?string $message,
        protected int     $status = Response::HTTP_OK,
        protected bool    $hasRedirect = false,
        protected ?string $url = null,
        protected ?array  $data = null,
        protected ?string $file_path = null,
        protected array   $headers = []
    ) {}

    /**
     * @return JsonResponse
     */
    public function toResponse(): JsonResponse
    {
        return response()->json([
            'hasRedirect' => $this->hasRedirect,
            'url' => $this->url,
            'message' => $this->message,
            'data' => $this->data,
        ], $this->status, $this->headers);
    }
}
