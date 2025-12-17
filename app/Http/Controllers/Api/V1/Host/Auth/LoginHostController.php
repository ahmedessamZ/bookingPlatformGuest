<?php

namespace App\Http\Controllers\Api\V1\Host\Auth;

use App\DTOs\Host\Auth\LoginHostDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Host\Auth\LoginHostRequest;
use App\Http\Resources\Api\V1\Host\Profile\HostResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\User\LoginHostService;
use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;
use Throwable;

class LoginHostController extends Controller
{
    protected $loginHostService;

    public function __construct(LoginHostService $loginHostService)
    {
        $this->loginHostService = $loginHostService;
    }

    /**
     * @param LoginHostRequest $request
     * @return JsonResponse
     * @throws Throwable
     */
    public function index(LoginHostRequest $request): JsonResponse
    {
        try {
            $dto = new LoginHostDTO($request->all());
            $loginService = $this->loginHostService->setDTO($dto)->execute();
            $user = $loginService->getUser();

            if (!$user) {
                throw new AuthenticationException($dto->getEmail() ? __('Wrong Email or Password') : __('Wrong Phone or Password'));
            }
            $checkResult = $loginService->checkUserStatus($user);

            if (!$checkResult){
                throw new AuthenticationException(__('User_is_suspend'));
            }
            return (new DataResponse(
                (new HostResource($user))->additional(['access_token' => true])
            ))->toJson();
        } catch (AuthenticationException $e) {
            return (new ErrorResponse(
                $e->getMessage(),
                null,
                HTTPResponse::HTTP_BAD_REQUEST
            ))->toJson();
        } catch (Exception $th) {
            Log::error('error in LoginHostController', ['error' => $th->getMessage()]);
            return (new ErrorResponse(__('Oops! something went wrong.'), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }
    }

    function logout()
    {
        try {
            auth()->user()->currentAccessToken()->delete();
            auth()->user()->notificationTokens()->where('fcm_token', request('device_token'))->delete();

            return (new DataResponse(null, HTTPResponse::HTTP_OK, __('Logged out successfully')))->toJson();
        } catch (Throwable $th) {
            Log::error('error in logout function LoginUserController', ['error' => $th]);
            return (new ErrorResponse(__('Oops! something went wrong.'), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
