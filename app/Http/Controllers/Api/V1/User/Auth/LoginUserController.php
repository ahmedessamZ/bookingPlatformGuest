<?php

namespace App\Http\Controllers\Api\V1\User\Auth;

use App\DTOs\User\Auth\CreateVerificationDTO;
use App\DTOs\User\Auth\LoginUserDTO;
use App\Enum\UserVerificationActions;
use App\Enum\UserVerificationTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\Auth\LoginUserRequest;
use App\Http\Resources\Api\V1\Guest\User\UserResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\User\CheckIfUserExistsService;
use App\Services\User\CreateVerificationService;
use App\Services\User\GetVerificationTokenService;
use App\Services\User\IssueTokenService;
use App\Services\User\LoginUserService;
use App\Services\User\RegisterUserService;
use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;
use Throwable;

class LoginUserController extends Controller
{
    protected $registerUserService;
    protected $checkIfUserExistsService;
    protected $IssueTokenService;
    protected $loginUserService;
    private  $getVerificationTokenService;
    private  $createVerificationService;

    public function __construct(
        RegisterUserService      $registerUserService,
        CheckIfUserExistsService $checkIfUserExistsService,
        IssueTokenService        $issueTokenService,
        LoginUserService         $loginUserService,
        GetVerificationTokenService      $getVerificationTokenService,
        CreateVerificationService $createVerificationService

    )
    {
        $this->registerUserService = $registerUserService;
        $this->checkIfUserExistsService = $checkIfUserExistsService;
        $this->IssueTokenService = $issueTokenService;
        $this->loginUserService = $loginUserService;
        $this->getVerificationTokenService = $getVerificationTokenService;
        $this->createVerificationService = $createVerificationService;
    }

    /**
     * @param LoginUserRequest $request
     * @return JsonResponse
     * @throws Throwable
     */
    public function index(LoginUserRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();
            $dto = new LoginUserDTO($request->all());
            $loginService = $this->loginUserService->setDTO($dto)->execute();
            $user = $loginService->getUser();
            if (!$user) {
                throw new AuthenticationException(__('Wrong Phone or Password'));
            }

            if ($user->userIsRegisteredBySocial()) {
                throw new AuthenticationException(__('you_must_log_in_using_your_account', ["social_type" => $user->social_type]));
            }

            if (!$user->phone_verified_at){

                $dto = new CreateVerificationDTO([
                    'user_id' => $user->id,
                    'type' => UserVerificationTypes::PHONE->value,
                    'action' => UserVerificationActions::RESEND_OTP->value
                ]);

                $this->createVerificationService->setDTO($dto)->execute();
                $otp =  $this->createVerificationService->getOTP();
                //TODO ::  SEND SMS
                DB::commit();
                return (new DataResponse([
                    'verification_token' =>  $this->createVerificationService->getToken()
                ]))->toJson();
            }
            DB::commit();
            return (new DataResponse(
                (new UserResource($user))->additional(['access_token' => true])
            ))->toJson();
        } catch (AuthenticationException $e) {
            DB::rollBack();
            return (new ErrorResponse(
                $e->getMessage(),
                null,
                Response::HTTP_BAD_REQUEST
            ))->toJson();
        } catch (Exception $th) {
            DB::rollBack();
            dd($th);
            Log::error('error in LoginUserController', ['error' => $th->getTrace()]);
            return (new ErrorResponse(__('Oops! something went wrong.'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }

    /**
     * @return JsonResponse
     */
    function logout()
    {
        try {
            auth()->user()->tokens()->delete();
            auth()->user()->notificationTokens()->delete();

            return (new DataResponse(null, HTTPResponse::HTTP_OK, __('Logged out successfully')))->toJson();
        } catch (Throwable $th) {
            Log::error('error in logout function LoginUserController', ['error' => $th->getTrace()]);
            return (new ErrorResponse(__('Oops! something went wrong.'), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
