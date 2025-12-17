<?php

namespace App\Http\Controllers\Api\V2\User\Auth;

use App\DTOs\User\Auth\V2\CompleteUserDTO;
use App\DTOs\User\Auth\V2\LoginUserDTO;
use App\Http\Requests\Api\User\Auth\V2\CompleteUserRequest;
use App\Http\Requests\Api\User\Auth\V2\LoginUserRequest;
use App\Http\Resources\Api\V1\Guest\User\UserResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\User\CompleteUserProfileService;
use App\Services\User\LoginUserV2Service;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LoginUserController
{
    public function __construct(
        private LoginUserV2Service $loginUserV2Service,
        private CompleteUserProfileService $completeUserProfileService,
    )
    {}

    public function login(LoginUserRequest $loginUserRequest)
    {
        try {
            $dto = new LoginUserDTO($loginUserRequest->all());
            $loginService = $this->loginUserV2Service->setDTO($dto)->execute();
            $user = $loginService->getUser();
            return (new DataResponse((new UserResource($user))->additional(["verification_token" => $loginService->getVerificationCode()])))->toJson();
        } catch (AuthenticationException $authenticationException) {
            return (new ErrorResponse($authenticationException->getMessage(), null, Response::HTTP_BAD_REQUEST))->toJson();
        } catch (\Exception $th) {
            Log::error('error in LoginUserController V2', ['error' => $th->getTrace()]);
            return (new ErrorResponse(__('Oops! Something went wrong.'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }

    public function completeProfile(CompleteUserRequest $completeUserRequest)
    {
        try {
            $dto = new CompleteUserDTO($completeUserRequest->all());
            $completeProfileService = $this->completeUserProfileService->setDTO($dto)->execute();
            $user = $completeProfileService->getUser();
            return (new DataResponse(new UserResource($user)))->toJson();
        } catch (\Exception $th) {
            Log::error('error in LoginUserController V2', ['error' => $th->getTrace()]);
            return (new ErrorResponse(__('Oops! Something went wrong.'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
