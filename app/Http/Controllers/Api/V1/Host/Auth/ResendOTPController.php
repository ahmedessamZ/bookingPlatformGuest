<?php

namespace App\Http\Controllers\Api\V1\Host\Auth;

use App\DTOs\Host\Auth\CreateVerificationDTO;
use App\Enum\UserVerificationActions;
use App\Enum\UserVerificationTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Host\Auth\ResendOTPRequest;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\User\CreateVerificationService;
use App\Services\User\GetUserByVerificationToken;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ResendOTPController extends Controller
{
    protected $getUserByVerificationToken;
    protected $createVerificationService;

    public function __construct(
        GetUserByVerificationToken $getUserByVerificationToken,
        CreateVerificationService $createVerificationService
    ) {
        $this->getUserByVerificationToken = $getUserByVerificationToken;
        $this->createVerificationService = $createVerificationService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     * @throws \Throwable
     */
    public function index(ResendOTPRequest $request): \Illuminate\Http\JsonResponse
    {
        try {

            $this->getUserByVerificationToken->setToken($request->token)->execute();
            $user_id = $this->getUserByVerificationToken->getUserId();

            if (!$user_id) {
                throw new AuthenticationException(__('user_not_found'));
            }

            $data = [
                'user_id' => $user_id,
                'type' => UserVerificationTypes::PHONE->value,
                'action' => UserVerificationActions::RESEND_OTP->value
            ];
            $dto = new CreateVerificationDTO($data);

            $this->createVerificationService->setDTO($dto)->execute();
            $token = $this->createVerificationService->getToken();
            $otp =  $this->createVerificationService->getOTP();
            // TODO :: Send Mail otp to user to resend OTP

            return (new DataResponse([
                'verification_token' => $token
            ]))->toJson();
        }catch (AuthenticationException $e) {

            return (new ErrorResponse(
                $e->getMessage(),
                null,
                Response::HTTP_BAD_REQUEST
            ))->toJson();
        }
        catch (\Exception $th) {
            Log::error('error in ResendOTPController Controller', ['error' => $th]);
            return (new ErrorResponse(__('Oops! something went wrong.'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
