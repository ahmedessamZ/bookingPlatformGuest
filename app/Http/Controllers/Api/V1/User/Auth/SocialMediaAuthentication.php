<?php

namespace App\Http\Controllers\Api\V1\User\Auth;

use App\DTOs\User\Auth\CompleteSocialUserDTO;
use App\DTOs\User\Auth\CreateVerificationDTO;
use App\DTOs\User\Auth\SocialLoginUserDTO;
use App\Enum\UserVerificationActions;
use App\Enum\UserVerificationTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\Auth\CompleteSocialUserRequest;
use App\Http\Requests\Api\User\Auth\SocialLoginUserRequest;
use App\Http\Resources\Api\V1\Guest\User\UserIfPhoneNotVerifiedResource;
use App\Http\Resources\Api\V1\Guest\User\UserResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\User\CreateVerificationService;
use App\Services\User\GetVerificationTokenService;
use App\Services\User\SocialMediaCompleteUserService;
use App\Services\User\SocialMediaLoginUserService;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;

class SocialMediaAuthentication extends Controller
{
    private $socialMediaLoginUserService;
    private $socialMediaCompleteUserService;
    private $getVerificationTokenService;
    private $createVerificationService;

    public function __construct(
        SocialMediaLoginUserService $socialMediaLoginUserService,
        SocialMediaCompleteUserService $socialMediaCompleteUserService,
        GetVerificationTokenService $getVerificationTokenService,
        CreateVerificationService $createVerificationService
    )
    {
        $this->socialMediaLoginUserService = $socialMediaLoginUserService;
        $this->socialMediaCompleteUserService = $socialMediaCompleteUserService;
        $this->getVerificationTokenService = $getVerificationTokenService;
        $this->createVerificationService = $createVerificationService;
    }

    public function login(SocialLoginUserRequest $socialLoginUserRequest)
    {
        $dto = new SocialLoginUserDTO($socialLoginUserRequest->validated());
        $me = $this->socialMediaLoginUserService->setDTO($dto)->execute()->getUser();
        if (!$me) {
            Log::error("Can't get social user or create it", $socialLoginUserRequest->validated());
            return (new ErrorResponse(__('Oops! something went wrong. Pleas try again later'), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }

//        if ($me->userIsCompleteProfile() && !$me->phone_verified_at){
//            try {
//                $token = $this->getVerificationTokenService->setActions([UserVerificationActions::REGISTER->value,UserVerificationActions::UPDATE_PHONE->value])
//                                                        ->setType(UserVerificationTypes::PHONE->value)
//                                                        ->setUser($me)
//                                                        ->execute()
//                                                        ->getToken();
//            }catch (\Exception $exception) {
//                $dto = new CreateVerificationDTO([
//                    'user_id'   => $me->id,
//                    'type'      => UserVerificationTypes::PHONE->value,
//                    'action'    => UserVerificationActions::REGISTER->value
//                ]);
//                $this->createVerificationService->setDTO($dto)->execute();
//                $token = $this->createVerificationService->getToken();
//            }
//
//            return (new DataResponse((new UserIfPhoneNotVerifiedResource($me))->additional(['verification_token' => $token])))->toJson();
//        }

        return (new DataResponse((new UserResource($me))->additional(['access_token' => true])))->toJson();
    }

    public function completeProfile(CompleteSocialUserRequest $completeSocialUserRequest)
    {
        $dto = new CompleteSocialUserDTO($completeSocialUserRequest->validated());
        $me = $this->socialMediaCompleteUserService->setDTO($dto)->execute()->getUser();
        if (!$me) {
            Log::error("Can't get complete social user", $completeSocialUserRequest->validated());
            return (new ErrorResponse(__('Oops! something went wrong. Pleas try again later'), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }

        // TODO :: Send SMS otp to user to resend OTP

        return (new DataResponse([
            'verification_token' => $this->socialMediaCompleteUserService->geVerificationToken()
        ]))->toJson();
    }

}
