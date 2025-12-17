<?php

namespace App\Http\Controllers\Api\V1\Host\Profile;

use App\Http\Requests\Api\Host\Profile\UpdateEmailRequest;
use App\Services\User\ActivateEmailService;
use App\Services\User\CreateVerificationService;
use App\Services\User\UpdateEmailService;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\User\GetAuthService;
use Filament\Notifications\Auth\VerifyEmail;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;

class UpdateEmailController extends Controller
{
    protected CreateVerificationService $createVerificationService;
    protected UpdateEmailService $updateEmailService;
    protected ActivateEmailService $activateEmailService;

    public function __construct(
        UpdateEmailService $updateEmailService,
        CreateVerificationService $createVerificationService,
        ActivateEmailService  $activateEmailService
    ) {
        $this->updateEmailService = $updateEmailService;
        $this->createVerificationService = $createVerificationService;
        $this->activateEmailService = $activateEmailService;
    }
    public function update(UpdateEmailRequest $request): JsonResponse
    {
        try {
            $user = (new GetAuthService())->execute();
            $this->updateEmailService->setId($user->id)->setEmail($request->email)->execute();
            $url = URL::temporarySignedRoute(
                'verification.verify',
                now()->addMinutes(30),
                ['id' => $user->id, 'hash' => sha1($user->email)]
            );
            $verifyEmail = new VerifyEmail();
            $verifyEmail->url = $url;
            $user->notify($verifyEmail);
            return (new DataResponse(null, HTTPResponse::HTTP_OK, __('Verification link sent successfully')))->toJson();
        } catch (\Exception $th) {
            Log::error('error in update method in class UpdateEmailController extends Controller', ['error' => $th]);
            return (new ErrorResponse($th->getMessage(), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
