<?php

namespace App\Http\Controllers\Api\V1\User\Auth;

use App\DTOs\User\Auth\CreateVerificationDTO;
use App\DTOs\User\Auth\OTPVerificationDTO;
use App\DTOs\User\Profile\SetPasswordDTO;
use App\Enum\UserVerificationActions;
use App\Enum\UserVerificationTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\Auth\RequestResetPasswordRequest;
use App\Http\Requests\Api\User\Auth\SetPasswordRequest;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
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
     * @return JsonResponse
     * @throws \Throwable
     */
    public function requestResetPassword(RequestResetPasswordRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();
            $this->checkIfUserExistsService->setPhone($request->phone)->execute();
            $user = $this->checkIfUserExistsService->getUser();
            if (!$user) {
                throw new AuthenticationException(__('user_not_found'));
            }

            if ($user->userIsRegisteredBySocial()) {
                throw new AuthenticationException(__('you_must_log_in_using_your_account', ["social_type" => $user->social_type]));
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
            DB::commit();
            return (new DataResponse([
                'verification_token' => $token
            ]))->toJson();
        } catch (AuthenticationException $e) {
            DB::rollBack();
            return (new ErrorResponse(
                $e->getMessage(),
                null,
                Response::HTTP_BAD_REQUEST
            ))->toJson();
        } catch (Exception $th) {
            DB::rollBack();
            Log::error('error in requestResetPassword method in resetPAsswordController', ['error' => $th->getTrace()]);
            return (new ErrorResponse(__('Oops! something went wrong.'), null, 400))->toJson();
        }
    }


    public function resetPassword(SetPasswordRequest $request)
    {
        try {
            DB::beginTransaction();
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
            DB::commit();
            return (new DataResponse(null, HTTPResponse::HTTP_OK, __('Password updated successfully')))->toJson();
        } catch (AuthenticationException $e) {
            DB::rollBack();
            return (new ErrorResponse(
                $e->getMessage(),
                null,
                Response::HTTP_BAD_REQUEST
            ))->toJson();
        } catch (Exception $th) {
            DB::rollBack();
            Log::error('error in ResetPassword Controller', ['error' => $th->getTrace()]);
            return (new ErrorResponse(__('Oops! something went wrong.'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
