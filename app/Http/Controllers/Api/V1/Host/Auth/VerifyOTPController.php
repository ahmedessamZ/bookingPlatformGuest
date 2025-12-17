<?php

namespace App\Http\Controllers\Api\V1\Host\Auth;

use App\DTOs\Host\Auth\OTPVerificationDTO;
use App\DTOs\User\Auth\CreateVerificationDTO;
use App\Enum\UserVerificationActions;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Host\Auth\VerifyOTPRequest;
use App\Http\Resources\Api\V1\Guest\User\UserResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\User\ActivatePhoneService;
use App\Services\User\CreateVerificationService;
use App\Services\User\IssueTokenService;
use App\Services\User\OTPVerificationService;
use ErrorException;
use Exception;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;

class VerifyOTPController extends Controller
{
    protected OTPVerificationService $oTPVerificationService;
    protected IssueTokenService $issueTokenService;
    protected CreateVerificationService $createVerificationService;
    protected ActivatePhoneService $activatePhoneService;

    public function __construct(
        OTPVerificationService    $oTPVerificationService,
        IssueTokenService         $issueTokenService,
        CreateVerificationService $createVerificationService,
        ActivatePhoneService      $activatePhoneService
    )
    {
        $this->oTPVerificationService = $oTPVerificationService;
        $this->issueTokenService = $issueTokenService;
        $this->createVerificationService = $createVerificationService;
        $this->activatePhoneService = $activatePhoneService;
    }

    /**
     * Display a listing of the resource.
     *
     * @var VerifyOTPRequest $request
     */
    public function index(VerifyOTPRequest $request)
    {
        //TODO We enhance this function urgently
        try {
            $dto = new OTPVerificationDTO($request->all());
            $this->oTPVerificationService->setDTO($dto)->execute();
            $user_verification = $this->oTPVerificationService->getUserVerification();

            $user = $user_verification->user;

            $this->activatePhoneService->setId($user->id)->execute();
            $user = $this->activatePhoneService->getUser();

            $data = [
                'user_id' => $user->id,
            ];
            $dto = new CreateVerificationDTO($data);
            $this->createVerificationService->setDTO($dto)->execute();
            $token = $this->createVerificationService->getToken();


            if (in_array($user_verification->action, [UserVerificationActions::REGISTER->value, UserVerificationActions::RESEND_OTP->value, UserVerificationActions::SEND_OTP->value])) {
                return (new DataResponse((new UserResource($user))->additional(['access_token'=>true])))->toJson();
            }

            return (new DataResponse((new UserResource($user->refresh()))->additional(["verification_token" => $token])))->toJson();
        } catch (ErrorException $th) {
            Log::error('error in VerifyOTPController', ['error' => $th]);
            return (new ErrorResponse($th->getMessage(), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        } catch (Exception $th) {
            Log::error('error in VerifyOTPController', ['error' => $th]);
            return (new ErrorResponse(__('Oops! something went wrong.'), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
