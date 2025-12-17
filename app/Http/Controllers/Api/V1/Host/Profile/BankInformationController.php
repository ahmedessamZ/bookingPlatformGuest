<?php

namespace App\Http\Controllers\Api\V1\Host\Profile;

use App\DTOs\Host\Profile\UpdateBankInformationDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Host\Profile\UpdateBankInformationRequest;
use App\Http\Resources\Api\V1\Host\Profile\HostResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\User\GetAuthService;
use App\Services\User\UpdateBankInformationService;
use Exception;
use Illuminate\Support\Facades\Log;

class BankInformationController extends Controller
{
    public function __construct(
        private UpdateBankInformationService $bankInformationService,
    )
    {
    }

    public function update(UpdateBankInformationRequest $request)
    {
        try {
            $dto = new UpdateBankInformationDTO($request->only([
                "holder_name", "bank_name", "account_number", "iban"
            ]));
            $this->bankInformationService->setDto($dto)->execute();
            $currentUser = (new GetAuthService())->execute();
            return (new DataResponse((new HostResource($currentUser))))->toJson();
        } catch (Exception $e) {
            Log::error(__CLASS__ . " | " . $e->getMessage(), $e->getTrace());
            return (new ErrorResponse(__('something went wrong'), null, \Symfony\Component\HttpFoundation\Response::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
