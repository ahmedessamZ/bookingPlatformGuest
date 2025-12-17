<?php

namespace App\Http\Controllers\Auth;

use App\DTOs\User\Auth\CreateVerificationDTO;
use App\Enum\UserActivation;
use App\Enum\UserType;
use App\Enum\UserVerificationActions;
use App\Enum\UserVerificationTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\VerifyOTPRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Models\UserVerification;
use App\Services\Response\WebSuccessResponse;
use App\Services\User\CreateVerificationService;
use App\Services\User\LoginUserV2Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\User\GetVerificationTokenService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Laravel\Socialite\Facades\Socialite;
use Lunaweb\RecaptchaV3\Facades\RecaptchaV3;

class AuthenticatedSessionController extends Controller
{

    public function __construct(
        private LoginUserV2Service $loginUserV2Service,
        private CreateVerificationService $createVerificationService,
        private GetVerificationTokenService $getVerificationTokenService,

    ) {}

    /**
     * Display the login view.
     */
    public function create(): \Illuminate\Http\RedirectResponse
    {
        return redirect()->route('home');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): JsonResponse
    {
        if($request->get('login_method') === UserVerificationTypes::PHONE->value) {
            $action = "phone_login";
        } else {
            $action = "email_login";
        }

        $checkPassed = validateGoogleRecaptcha($request->get('g-recaptcha-response'),$action);

        if(!$checkPassed){
            return (new WebSuccessResponse(
                message: __('something went wrong ... please try again'),
                hasRedirect: false,
                url: null,
                status: Response::HTTP_BAD_REQUEST,
            ))->toResponse();
        }
        // remove + from $request->get('country_code') if exists
        $request->merge(['country_code' => str_replace('+', '', $request->get('country_code'))]);

        // get user or create it if not exists
        if ($request->get('login_method') === UserVerificationTypes::PHONE->value) {
            $user = User::where('phone', $request->get('phone'))->where('c_code', $request->get('country_code'))->first();
        } else {
            $user = User::where('email', $request->get('email'))->first();
        }

        if(isset($user) && $user->type == UserType::HOST->value) {
            return response()->json([
                'showHostRedirect' => true,
                'hostUrl' => env('HOST_WEBSITE'),
                'message' => trans('You are not allowed to login as a host in the guest website.'),
                'title' => trans('Host Login'),
                'confirmText' => trans('Go to Host Login'),
                'cancelText' => trans('Cancel')
            ], Response::HTTP_BAD_REQUEST);
        }

        if (!$user) {
            $userType = $request->has('company_type') && $request->get('company_type') ? UserType::COMPANY->value : UserType::USER->value;
            if ($request->get('login_method') === UserVerificationTypes::PHONE->value) {
                $user = User::create([
                    'phone' => $request->get('phone'),
                    'c_code' => $request->get('country_code'),
                    'type' => $userType,
                ]);
            } else {
                $user = User::create([
                    'email' => $request->get('email'),
                    'type' => $userType,
                ]);
            }
        }

        $data = [
            'user_id' => $user->id,
            'type' => $request->get('phone') ? UserVerificationTypes::PHONE->value : UserVerificationTypes::EMAIL->value,
            'action' => UserVerificationActions::REGISTER->value
        ];

        $dto = new CreateVerificationDTO($data);

        $this->createVerificationService->setDTO($dto)->execute();
        $token = $this->createVerificationService->getToken();
        $otp =  $this->createVerificationService->getOTP();

        return (new WebSuccessResponse(
            message: __('Login successful'),
            hasRedirect: false,
            url: null,
            data: [
                'token' => $token,
                'otp' => $otp
            ],
        ))->toResponse();
    }

    /**
     * Handle an incoming authentication request.
     */
    public function verifyOTP(VerifyOTPRequest $request): JsonResponse
    {
        // convert otp array to string
        $otp = implode('', $request->get('otp'));

        $token = UserVerification::where('token', $request->get('token'))->where('otp', $otp)->first();

        if (!$token) {
            return (new WebSuccessResponse(
                message: __('Invalid OTP'),
                hasRedirect: false,
                url: null,
                status: Response::HTTP_BAD_REQUEST,
            ))->toResponse();
        }

        $user = User::find($token->user_id);

        if ($user->activation == UserActivation::SUSPEND->value) {
            return (new WebSuccessResponse(
                message: __('Your account is suspended'),
                hasRedirect: false,
                url: null,
                status: Response::HTTP_BAD_REQUEST,
            ))->toResponse();
        }

        Auth::guard('web')->loginUsingId($user->id);

        return (new WebSuccessResponse(
            message: __('Login successful'),
            hasRedirect: true,
            url: null,
        ))->toResponse();
    }

    public function updatePhoneVerifyOTP(VerifyOTPRequest $request): JsonResponse
    {
        $otp = implode('', $request->get('otp'));

        $token = UserVerification::where('token', $request->get('token'))->where('otp', $otp)->first();

        if (!$token) {
            return (new WebSuccessResponse(
                message: __('Invalid OTP'),
                hasRedirect: false,
                url: null,
                status: Response::HTTP_BAD_REQUEST,
            ))->toResponse();
        }

        $user = User::find($token->user_id);
        
        $user->update([
            'phone' => $request->get('phone'),
            'c_code' => $request->get('country_code')
        ]);
        $token->delete();
        return (new WebSuccessResponse(
            message: __('Phone updated successfully'),
            hasRedirect: true,
            url: null,
        ))->toResponse();
    }

    public function updateEmailVerifyOTP(VerifyOTPRequest $request): JsonResponse
    {
        $otp = implode('', $request->get('otp'));

        $token = UserVerification::where('token', $request->get('token'))->where('otp', $otp)->first();

        if (!$token) {
            return (new WebSuccessResponse(
                message: __('Invalid OTP'),
                hasRedirect: false,
                url: null,
                status: Response::HTTP_BAD_REQUEST,
            ))->toResponse();
        }

        $user = User::find($token->user_id);
        
        $user->update([
            'email' => $request->get('email'),
        ]);
        $token->delete();
        return (new WebSuccessResponse(
            message: __('Email updated successfully'),
            hasRedirect: true,
            url: null,
        ))->toResponse();
    }

    /**
     * Resend OTP code.
     */
    public function resendOTP(Request $request): JsonResponse
    {
        $checkPassed = validateGoogleRecaptcha($request->get('g-recaptcha-response'),'resend_otp');

        if(!$checkPassed){
            return (new WebSuccessResponse(
                message: __('something went wrong ... please try again'),
                hasRedirect: false,
                url: null,
                status: Response::HTTP_BAD_REQUEST,
            ))->toResponse();
        }
        $token = UserVerification::where('token', $request->get('token'))->first();

        if (!$token) {
            return (new WebSuccessResponse(
                message: __('something went wrong'),
                hasRedirect: false,
                url: null,
                status: Response::HTTP_BAD_REQUEST,
            ))->toResponse();
        }

        $data = [
            'user_id' => $token->user_id,
            'type' => $token->type == 'phone' ? UserVerificationTypes::PHONE->value : UserVerificationTypes::EMAIL->value,
            'action' => UserVerificationActions::RESEND_OTP->value
        ];

        $dto = new CreateVerificationDTO($data);

        $this->createVerificationService->setDTO($dto)->execute();
        $token = $this->createVerificationService->getToken();
        $otp =  $this->createVerificationService->getOTP();

        return (new WebSuccessResponse(
            message: __('Resent OTP successful'),
            hasRedirect: false,
            url: null,
            data: [
                'token' => $token,
                'otp' => $otp,
            ],
        ))->toResponse();
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return (new WebSuccessResponse(
            message: __('Logged-out successful'),
            hasRedirect: true,
            url: null,
        ))->toResponse();
    }

    public function redirectToGoogle(): \Symfony\Component\HttpFoundation\RedirectResponse
    {
        session(['url.intended' => url()->previous()]);

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request): \Illuminate\Http\RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            \Log::error('Google callback error: ' . $e->getMessage());
            return redirect()->back()->withErrors('Unable to login using Google.');
        }

        \Log::info('Google user details', ['googleUser' => $googleUser]);
        $user = User::where('email', $googleUser->getEmail())->first();
        if (!$user) {
            $user = User::create([
                'email' => $googleUser->getEmail(),
                'first_name'  => $googleUser->getName(),
                'type'  => UserType::USER->value,
                'social_type' => 'Google',
                'social_id' => $googleUser->getId(),
                'activation' => UserActivation::ACTIVE->value,
                'email_verified_at' => now(),
            ]);
        }

        Auth::guard('web')->login($user, true);
        return redirect()->intended('/');
    }
}
