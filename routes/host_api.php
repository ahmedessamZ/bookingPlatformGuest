<?php

use App\Http\Controllers\Api\V1\Host\Auth\LoginHostController;
use App\Http\Controllers\Api\V1\Host\Auth\RegisterHostController;
use App\Http\Controllers\Api\V1\Host\Auth\ResetPasswordController;
use App\Http\Controllers\Api\V1\Host\Auth\VerifyOTPController;
use App\Http\Controllers\Api\V1\Host\Booking\BookingController;
use App\Http\Controllers\Api\V1\Host\Configuration\ConfigurationController;
use App\Http\Controllers\Api\V1\Host\Configuration\LookUpController;
use App\Http\Controllers\Api\V1\Host\ContactUs\ContactUsController;
use App\Http\Controllers\Api\V1\Host\Experience\ExperienceController;
use App\Http\Controllers\Api\V1\Host\Experience\HomeController;
use App\Http\Controllers\Api\V1\Host\Faq\FaqController;
use App\Http\Controllers\Api\V1\Host\Notification\NotificationController;
use App\Http\Controllers\Api\V1\Host\Profile\BankInformationController;
use App\Http\Controllers\Api\V1\Host\Profile\ProfileController;
use App\Http\Controllers\Api\V1\Host\Profile\UpdateEmailController;
use App\Http\Controllers\Api\V1\Host\Profile\UpdatePhoneController;
use App\Http\Controllers\Api\V1\Host\Reviews\ReviewsController;
use App\Http\Controllers\Api\V1\User\Auth\ResendOTPController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

// Auth
Route::group(['prefix' => 'auth'], function () {
    Route::post('login', [LoginHostController::class, 'index']);
    Route::post('register', [RegisterHostController::class, 'store']);
    Route::post('request-phone-reset-password', [ResetPasswordController::class, 'requestPhoneResetPassword']);
    Route::post('request-email-reset-password', [ResetPasswordController::class, 'requestEmailResetPassword']);
    Route::post('set-password', [ResetPasswordController::class, 'resetPassword']);
    Route::post('resend-otp', [ResendOTPController::class, 'index']);
    Route::post('verify-otp', [VerifyOTPController::class, 'index']);
    Route::post('logout', [LoginHostController::class, 'logout'])->middleware(AUTH_MIDDLEWARE);

});

// Configurations
Route::group(['prefix' => 'configurations'], function () {
    Route::get('/', [ConfigurationController::class, 'index']);
    Route::patch('/', [ProfileController::class, 'updateGeneralConfiguration'])->middleware(AUTH_MIDDLEWARE);
    Route::patch('device-token', [NotificationController::class, 'updateFcmToken'])->middleware(AUTH_MIDDLEWARE);
});

// Lookups
Route::get('lookups', [LookUpController::class, 'index']);
Route::get('/faq', [FaqController::class, 'faq']);
Route::get('/pages/{slug}', [FaqController::class, 'staticPages']);
Route::get('/about-us', [FaqController::class, 'aboutUs']);
Route::get('/blogs', [BlogController::class, 'getLatestBlogs']);

Route::group(['middleware' => AUTH_MIDDLEWARE], function () {
// Home route (authenticated)
    Route::get('/home', [HomeController::class, 'index']);

// Notification routes (authenticated)
    Route::group(['prefix' => 'notifications'], function () {
        Route::get("", [NotificationController::class, "index"]);
    });

// Profile routes (with authentication middleware)
    Route::group(['prefix' => 'profile'], function () {
        Route::get('/', [ProfileController::class, 'index']);
        Route::put('/', [ProfileController::class, 'update']);
        Route::post('request-change-phone', [UpdatePhoneController::class, 'update']);
        Route::post('request-change-email', [UpdateEmailController::class, 'update']);
    });

    Route::patch('bank-info', [BankInformationController::class, 'update']);

// Booking routes (authenticated)
    Route::group(['prefix' => 'booking'], function () {
        Route::get('/', [BookingController::class, 'index']);
        Route::get('/{booking}', [BookingController::class, 'show']);
        Route::get('/{booking}/cancel-message', [BookingController::class, 'cancelMessage']);
        Route::patch('/{booking}/approve', [BookingController::class, 'approve']);
        Route::match(['put', 'patch'], '/{booking}/reject', [BookingController::class, 'rejectBooking']);
        Route::match(['put', 'patch'], '/{booking}/cancel', [BookingController::class, 'cancelBooking']);
    });

    Route::group(['prefix' => 'experiences'], function () {
        Route::get('/', [ExperienceController::class, 'index']);
        Route::post('/step-1', [ExperienceController::class, 'storeStepOne']);
        Route::put('/{id}/step-2', [ExperienceController::class, 'updateStepTwo']);
        Route::put('/{id}/step-1', [ExperienceController::class, 'updateStepOne']);
        Route::put('{id}/step-3', [ExperienceController::class, 'updateStepThree']);
        Route::put('/{id}/step-4', [ExperienceController::class, 'updateStepFour']);
        Route::put('{id}/step-5', [ExperienceController::class, 'updateStepFive']);
        Route::get('{id}', [ExperienceController::class, 'show']);
    });

    Route::group(['prefix' => 'reviews'], function () {
        Route::get('/', [ReviewsController::class, 'getReviews']);

    });

    Route::post('contact-us', [ContactUsController::class, 'store']);
});


