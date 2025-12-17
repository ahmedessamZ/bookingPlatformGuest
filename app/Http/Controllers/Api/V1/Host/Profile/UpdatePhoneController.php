<?php

namespace App\Http\Controllers\Api\V1\Host\Profile;

use App\DTOs\User\Auth\CreateVerificationDTO;
use App\Enum\UserVerificationActions;
use App\Enum\UserVerificationTypes;
use App\Http\Requests\Api\Host\Profile\UpdatePhoneRequest;
use App\Services\User\CreateVerificationService;
use App\Services\User\UpdatePhoneService;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\User\UpdateTempPhoneService;
use Exception;
use App\Services\User\GetAuthService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;

class UpdatePhoneController extends Controller
{
    protected $createVerificationService;
    protected $updateTempPhoneService;


    public function __construct(
        UpdateTempPhoneService        $updateTempPhoneService,
        CreateVerificationService $createVerificationService
    )
    {
        $this->updateTempPhoneService = $updateTempPhoneService;
        $this->createVerificationService = $createVerificationService;
    }

    function update(UpdatePhoneRequest $request)
    {
        try {
            $user = (new GetAuthService())->execute();
            $this->updateTempPhoneService->setId($user->id)->setPhone($request->phone)->execute();
            $request->merge(['user_id' => $user->id,'type' => UserVerificationTypes::PHONE->value,'action' => UserVerificationActions::UPDATE_PHONE->value]);

            $dto = new CreateVerificationDTO($request->only('phone', 'user_id', 'type', 'action'));

            $this->createVerificationService->setDTO($dto)->execute();
            $token = $this->createVerificationService->getToken();

            return (new DataResponse([
                'verification_token' => $token
            ]))->toJson();
        } catch (Exception $th) {
            DB::rollBack();
            Log::error('error in update method in class UpdatePhoneController extends Controller', ['error' => $th]);
            return (new ErrorResponse($th->getMessage(), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
