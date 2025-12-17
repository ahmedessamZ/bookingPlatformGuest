<?php

use App\Http\Controllers\Api\V1\User\Configuration\LookUpController;
use App\Http\Controllers\Api\V1\User\Configuration\TempController;
use App\Http\Controllers\Api\V1\User\Auth\{
    LoginUserController,
    RegisterUserController,
    ResendOTPController,
    ResetPasswordController,
    SocialMediaAuthentication,
    VerifyOTPController,
};
use App\Http\Controllers\Api\V1\User\Booking\{
    BookingController,
    FeedbackController,
    PaymentController,
};
use App\Http\Controllers\Api\V1\User\Configuration\ConfigurationController;
use App\Http\Controllers\Api\V1\User\ContactUs\ContactUsController;
use App\Http\Controllers\Api\V1\User\Experience\{
    CategoryController,
    ExperienceController,
    FavoriteController,
    FilterLookupController,
    HomeController,
    ReviewsController,
};
use App\Http\Controllers\Api\V1\User\Faq\FaqController;
use App\Http\Controllers\Api\V1\User\Profile\{
    ProfileController,
    UpdateEmailController,
    UpdatePhoneController,
};
use App\Http\Controllers\Api\V1\User\Upload\UploadsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\User\Notification\NotificationController;

// Middleware constants
const AUTH_MIDDLEWARE = 'auth:api';
const COMPLETE_PROFILE_MIDDLEWARE = 'completed_profile';

// Auth routes
Route::group(['prefix' => 'auth'], function () {
    Route::post('register', [RegisterUserController::class, 'store']);
    Route::post('login', [LoginUserController::class, 'index']);
    Route::post('logout', [LoginUserController::class, 'logout'])->middleware(AUTH_MIDDLEWARE);
    Route::post('verify-otp', [VerifyOTPController::class, 'index']);
    Route::post('request-reset-password', [ResetPasswordController::class, 'requestResetPassword']);
    Route::post('set-password', [ResetPasswordController::class, 'resetPassword']);
    Route::post('resend-otp', [ResendOTPController::class, 'index'])->middleware("throttle:3,1");
    Route::post('social-login', [SocialMediaAuthentication::class, 'login']);
    Route::put('complete-profile', [SocialMediaAuthentication::class, 'completeProfile']);
    Route::post('social-register', [SocialMediaAuthentication::class, 'register']);
});

// Configurations
Route::get('configurations', [ConfigurationController::class, 'index']);
Route::patch('configurations', [ProfileController::class, 'updateGeneralConfiguration'])->middleware(AUTH_MIDDLEWARE);
Route::patch('configurations/device-token', [NotificationController::class, 'updateFcmToken'])->middleware(AUTH_MIDDLEWARE);

// Experiences
Route::group(['prefix' => 'experiences'], function () {
    Route::get('/', [ExperienceController::class, 'index'])->middleware(\App\Http\Middleware\FavoriteFilterMustAuthMiddleware::class);
    Route::get('/{experience}', [ExperienceController::class, 'show']);
    Route::get('/{experience}/reviews', [ReviewsController::class, 'reviews']);
    Route::patch('/{experience}/favorite', [FavoriteController::class, 'favorite'])->middleware(AUTH_MIDDLEWARE);
});

// FAQs and Static Pages
Route::get('/home', [HomeController::class, 'index']);
Route::get('/filters-lookups', [FilterLookupController::class, 'index']);
Route::get('/pages/{slug}', [FaqController::class, 'staticPages']);
Route::get('/faq', [FaqController::class, 'faq']);
Route::get('/about-us', [FaqController::class, 'aboutUs']);
Route::get('lookups', [LookUpController::class, 'index']);

Route::group(['prefix' => 'temps'], function () {
    Route::post('remove-user', [TempController::class, 'removeUser']);
});

// Contact Us
Route::post('contact-us', [ContactUsController::class, 'store']);

// Profile routes (with authentication middleware)
Route::group(['prefix' => 'profile', 'middleware' => [AUTH_MIDDLEWARE]], function () {
    Route::get('/', [ProfileController::class, 'index']);
    Route::put('/', [ProfileController::class, 'update'])->middleware([COMPLETE_PROFILE_MIDDLEWARE]);
    Route::patch('change-password', [ProfileController::class, 'updatePassword'])->middleware([COMPLETE_PROFILE_MIDDLEWARE]);
    Route::post('request-change-phone', [UpdatePhoneController::class, 'update'])->middleware([COMPLETE_PROFILE_MIDDLEWARE]);
    Route::post('request-change-email', [UpdateEmailController::class, 'update'])->middleware([COMPLETE_PROFILE_MIDDLEWARE]);
});

// Booking routes (authenticated)
Route::group(['prefix' => 'booking', 'middleware' => [AUTH_MIDDLEWARE]], function () {
    Route::post('check-promo-code', [BookingController::class, 'applyPromoCode']);
    Route::get('dates', [BookingController::class, 'getAvailableDates']);
    Route::get('/', [BookingController::class, 'getBookingHistory']);
    Route::get('/{booking}/rate/questions', [FeedbackController::class, 'getFeedbackQuestions']);
    Route::post('/{booking}/rate', [FeedbackController::class, 'submitFeedback']);
    Route::get('/{booking}', [BookingController::class, 'getBookingDetails']);
    Route::match(['put', 'patch'], '/{booking}/cancel', [BookingController::class, 'cancelBooking']);
    Route::get('/{booking}/cancel-message', [BookingController::class, 'cancelMessage']);
    Route::post('/{booking}/pay', [PaymentController::class, 'pay']);
    Route::post('/{booking}/confirm-pay', [PaymentController::class, 'confirmPay']);
    Route::post('/', [BookingController::class, 'storeBooking'])->middleware(COMPLETE_PROFILE_MIDDLEWARE);
});

// Notification routes (authenticated)
Route::group(['prefix' => 'notifications', 'middleware' => [AUTH_MIDDLEWARE]], function () {
    Route::get("", [NotificationController::class, "index"]);
});

// Uploads
Route::group(['prefix' => 'upload'], function () {
    Route::post('', [UploadsController::class, 'store']);
});

// Categories
Route::get('categories', [CategoryController::class, 'index']);

// Account management
Route::delete('/delete-account', [RegisterUserController::class, 'delete'])->middleware([AUTH_MIDDLEWARE]);
