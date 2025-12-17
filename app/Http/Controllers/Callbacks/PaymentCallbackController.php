<?php

namespace App\Http\Controllers\Callbacks;


use App\DTOs\User\Booking\CallBackPaymentDto;
use App\Http\Controllers\Controller;
use App\Services\Booking\CallbackPaymentService;
use Illuminate\Http\Request;

class PaymentCallbackController extends Controller
{
    private CallbackPaymentService $callbackPaymentService;

    public function __construct(
        CallbackPaymentService $callbackPaymentService
    )
    {
        $this->callbackPaymentService = $callbackPaymentService;
    }

    public function __invoke(Request $request)
    {
        $dto = new CallBackPaymentDto($request->all());
        return $this->callbackPaymentService->execute($dto);
    }
}
