<?php

namespace App\Http\Responses;

use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;
use Throwable;
use TypeError;

class ErrorResponse
{
    // TODO; use constructor promotion
    /**
     * @var Exception|Throwable|TypeError|null
     */
    protected  $exception;
    /**
     * @var array|Collection|null
     */
    private $errors;
    private ?string $message;
    private string $status;
    private int $code;

    public function __construct(string $message=null, $errors = null, int $status = HTTPResponse::HTTP_OK, int $code = 0, $exception = null)
    {
        $this->message = $message;
        $this->errors = $errors;
        $this->status = $status;
        $this->code = $code;
        $this->exception = $exception;
        $this->log();
    }

    /**
     * @return void
     */
    protected function log(): void
    {
        if ($this->status == HTTPResponse::HTTP_INTERNAL_SERVER_ERROR && $this->exception) {
            Log::error($this->exception);
        }
    }

    /**
     * @return JsonResponse
     */
    final public function toJson(): JsonResponse
    {
        return response()->json([
            'message' => $this->message,
            'errors' => $this->errors,
            'code' => $this->code,
        ], $this->status);
    }
}
