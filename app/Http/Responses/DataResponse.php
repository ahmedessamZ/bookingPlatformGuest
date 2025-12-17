<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;

class DataResponse
{
    // TODO; use constructor promotion
    /**
     * @var array|Collection|null
     */
    private $data;

    private ?string $message;

    private string $status;

    public function __construct($data = null, int $status = HTTPResponse::HTTP_OK, ?string $message = null)
    {
        $this->data = $data;
        $this->message = $message;
        $this->status = $status;
    }

    final public function toJson(): JsonResponse
    {
        return response()->json([
            'message' => $this->message,
            'data' => $this->data,
        ], $this->status);
    }
}
