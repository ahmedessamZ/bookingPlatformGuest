<?php

namespace App\Http\Controllers\Api\V1\Host\Auth;

use App\DTOs\Host\Auth\CreateVerificationDTO;
use App\DTOs\Host\Auth\OTPVerificationDTO;
use App\DTOs\Host\Profile\SetPasswordDTO;
use App\Enum\UserVerificationActions;
use App\Enum\UserVerificationTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Host\Auth\RequestEmailResetPasswordRequest;
use App\Http\Requests\Api\Host\Auth\RequestPhoneResetPasswordRequest;
use App\Http\Requests\Api\Host\Auth\SetPasswordRequest;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Notifications\ResetPasswordNotification;
use App\Services\User\CheckIfUserExistsService;
use App\Services\User\CreateVerificationService;
use App\Services\User\IssueTokenService;
use App\Services\User\OTPVerificationService;
use App\Services\User\SetPasswordService;
use App\Services\User\VerifyTokenService;
use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;
use Throwable;

class ResetPasswordController extends Controller
{
    protected $createVerificationService;
    protected $checkIfUserExistsService;
    protected $setPasswordService;
    protected $issueTokenService;
    protected $verifyTokenService;
    protected $oTPVerificationService;

    public function __construct(
        CreateVerificationService $createVerificationService,
        CheckIfUserExistsService  $checkIfUserExistsService,
        SetPasswordService        $setPasswordService,
        IssueTokenService         $issueTokenService,
        VerifyTokenService        $verifyTokenService,
        OTPVerificationService    $oTPVerificationService

    )
    {
        $this->createVerificationService = $createVerificationService;
        $this->checkIfUserExistsService = $checkIfUserExistsService;
        $this->setPasswordService = $setPasswordService;
        $this->issueTokenService = $issueTokenService;
        $this->verifyTokenService = $verifyTokenService;
        $this->oTPVerificationService = $oTPVerificationService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param RequestPhoneResetPasswordRequest $request
     * @return JsonResponse
     * @throws Throwable
     */
    public function requestPhoneResetPassword(RequestPhoneResetPasswordRequest $request): JsonResponse
    {
        try {

            $this->checkIfUserExistsService->setPhone($request->phone)->execute();
            $user = $this->checkIfUserExistsService->getUser();
            if (!$user) {
                throw new AuthenticationException(__('user_not_found'));
            }

            $data = [
                'user_id' => $user->id,
                'type' => UserVerificationTypes::PHONE->value,
                'action' => UserVerificationActions::RESET_PASSWORD->value
            ];
            $dto = new CreateVerificationDTO($data);

            $this->createVerificationService->setDTO($dto)->execute();
            $token = $this->createVerificationService->getToken();
            $otp = $this->createVerificationService->getOTP();
            // TODO :: Send SMS otp to user to reset password

            return (new DataResponse([
                'verification_token' => $token
            ]))->toJson();
        } catch (AuthenticationException $e) {

            return (new ErrorResponse(
                $e->getMessage(),
                null,
                HTTPResponse::HTTP_BAD_REQUEST
            ))->toJson();
        } catch (Exception $th) {

            Log::error('error in requestResetPassword method in ResetPasswordController', ['error' => $th]);
            return (new ErrorResponse(__('Oops! something went wrong.'), null, 400))->toJson();
        }
    }

    public function requestEmailResetPassword(RequestEmailResetPasswordRequest $request): JsonResponse
    {
        try {

            $this->checkIfUserExistsService->setEmail($request->email)->execute();
            $user = $this->checkIfUserExistsService->getUser();
            if (!$user) {
                return (new DataResponse(status: Response::HTTP_UNPROCESSABLE_ENTITY, message: __('email_not_found')))->toJson();
            }

            $data = [
                'user_id' => $user->id,
                'type' => UserVerificationTypes::EMAIL->value,
                'action' => UserVerificationActions::RESET_PASSWORD->value
            ];
            $dto = new CreateVerificationDTO($data);

            $this->createVerificationService->setDTO($dto)->execute();
            $token = $this->createVerificationService->getToken();
            $otp = $this->createVerificationService->getOTP();

            // Send Email OTP
            $user->notify(new ResetPasswordNotification($otp));


            return (new DataResponse([
                'verification_token' => $token
            ]))->toJson();
        } catch (AuthenticationException $e) {

            return (new ErrorResponse(
                $e->getMessage(),
                null,
                HTTPResponse::HTTP_BAD_REQUEST
            ))->toJson();
        } catch (Exception $th) {


            Log::error('Email reset password error:', ['error' => $th]);
            return (new ErrorResponse(__('Oops! something went wrong.'), null, 400))->toJson();
        }
    }

    public function resetPassword(SetPasswordRequest $request)
    {
        try {

            $dto = new OTPVerificationDTO($request->only('token', 'password'));
            $this->oTPVerificationService->setDTO($dto)->execute();
            $user_verification = $this->oTPVerificationService->getUserVerification();
            $user = $user_verification->user;

            if (!$user) {
                throw new AuthenticationException(__('Failed to set password'));
            }
            $request->merge(['user_id' => $user->id]);
            $dto = new SetPasswordDTO($request->all());
            $this->setPasswordService->setDTO($dto)->execute();

            if (!$this->setPasswordService->isSuccess()) {
                throw new AuthenticationException(__('Failed to set password'));
            }

            return (new DataResponse(null, HTTPResponse::HTTP_OK, __('Password updated successfully')))->toJson();
        } catch (AuthenticationException $e) {

            return (new ErrorResponse(
                $e->getMessage(),
                null,
                HTTPResponse::HTTP_BAD_REQUEST
            ))->toJson();
        } catch (Exception $th) {

            Log::error('error in ResetPassword Controller', ['error' => $th]);
            return (new ErrorResponse(__('Oops! something went wrong.'), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
