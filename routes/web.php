<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\B2bExperienceController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\FilterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MediaServiceeController;
use App\Http\Controllers\PayfortController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\FooterController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

use function Clue\StreamFilter\fun;

Route::get('/test', function () {
});


Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {
    $user = app(\App\Repositories\UserRepository::class)->find($id);

    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    // Check if the hash matches the user's email verification hash
    if (!hash_equals(sha1($user->email), $hash)) {
        return response()->json(['message' => 'Invalid verification link.'], 400);
    }

    if (!$user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
    }

    return redirect(url("?verified=1"));
})->middleware(['signed'])->name('verification.verify');


Route::any("payment-callback", \App\Http\Controllers\Callbacks\PaymentCallbackController::class);

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {

        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/popular-experiences', [HomeController::class, 'AllPopularAxperiencesPage'])->name('AllPopularAxperiencesPage');
        Route::get('/top-rated-experiences', [HomeController::class, 'AllTopRatedRxperiences'])->name('AllTopRatedRxperiences');
        Route::get('/category/{id}', [HomeController::class, 'showCategory'])->name('category.show');
        Route::get('/experience', [FilterController::class, 'experienceSearch'])->name('experience');
        Route::get('/stay', [FilterController::class, 'staySearch'])->name('stay');
        Route::get('/media', [MediaServiceeController::class, 'index'])->name('media.index');
        Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
        Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
        
        Route::prefix('b2b')->name('b2b.')->group(function () {
            Route::get('/', [B2bExperienceController::class, 'index'])->name('index');
            Route::get('/{type}', [B2bExperienceController::class, 'list'])->where('type', 'venues|experiences|trips')->name('list');
            Route::get('/detail/{slug}', [B2bExperienceController::class, 'show'])->name('show');
            Route::post('/request', [B2bExperienceController::class, 'store'])->name('request.store');
        });

        Route::get('/experience/{id}/{slug?}', [ExperienceController::class, 'show'])->name('experiences.show');
        Route::get('/checkout', [BookingController::class, 'checkout'])->name('checkout');
        Route::post('/checkout', [BookingController::class, 'store'])->name('booking.store');
        Route::post('check-promo-code-route', [App\Http\Controllers\Api\V1\User\Booking\BookingController::class, 'applyPromoCode'])->name('check-promo-code-route');
        Route::view('/NoBooking', 'pages.NoBooking')->name('NoBooking');
        Route::view('/booking-completed', 'pages.booking-completed')->name('booking.completed');
        Route::get('auth-user', function () {
            $user = User::first();

            Auth::loginUsingId($user->id);

            return auth('web')->user();
        });
        Route::get('/terms-of-use', [FooterController::class, 'termsOfUse'])->name('footer.terms-of-use');
        Route::get('/privacy-policy', [FooterController::class, 'privacyPolicy'])->name('footer.privacy-policy');
        Route::get('/faq', [FooterController::class, 'faq'])->name('footer.faq');
        Route::get('/contact-us', [FooterController::class, 'contactUs'])->name('footer.contact-us');
        Route::get('/about-us', [FooterController::class, 'aboutUs'])->name('footer.about-us');

        Route::middleware(['auth', 'verified'])->group(function () {
            Route::view('/dashboard', 'dashboard')->name('dashboard');
            Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
            Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::post('/profile/phone', [ProfileController::class, 'updatePhone'])->name('profile.phone.update');
            Route::post('/profile/email', [ProfileController::class, 'updateEmail'])->name('profile.email.update');
            Route::post('profile/verify-update-phone-otp', [AuthenticatedSessionController::class, 'updatePhoneVerifyOTP'])->name('submit.update.phone.otp');
            Route::post('profile/verify-update-email-otp', [AuthenticatedSessionController::class, 'updateEmailVerifyOTP'])->name('submit.update.email.otp');
            Route::post('profile/resend-otp', [AuthenticatedSessionController::class, 'resendOTP'])->name('submit.profile.resend-otp');
            Route::post('/favorite', [ProfileController::class, 'favorite'])->name('favorite');
            Route::get('/bookings', [ProfileController::class, 'bookingsIndex'])->name('bookings.index');
            Route::get('/bookings/{id}', [ProfileController::class, 'bookingDetails'])->name('bookings.show');
            Route::post('/cancel/{id}', [ProfileController::class, 'cancelBooking'])->name('cancel.page');
        });
        
        Route::post('/experience/{id}/reviews', [ExperienceController::class, 'addReview'])->name('reviews.store');
        Route::get('currency/{code}/switch', [HomeController::class, 'switchCurrency'])->name('currency.switch');

        require __DIR__ . '/auth.php';
    }
);


Route::view("experience_internal", "apps.deeplink");

Route::view("privacy", "pages.static.privacy");
Route::view("host-privacy", "pages.static.host-privacy");
Route::view("data-deletion", "pages.static.data-deletion");
Route::view("host-data-deletion", "pages.static.host-data-deletion");

// Payment routes
Route::group(['prefix' => 'payment'], function () {
    Route::get('/pay/{id}', [PayfortController::class, 'getPaymentPage'])->name('payment.page');
    Route::any('/merchantPageReturn', [PayfortController::class, 'getMerchantPageReturn'])->name('merchantPageReturn');
    Route::get('/redirect/{booking_ref}/{signature}', [PayfortController::class, 'handlePaymentRedirect'])
        ->name('payment.redirect');
});
Route::group(['prefix' =>  LaravelLocalization::setLocale() . '/payment'], function () {
    Route::get('/error', [PaymentController::class, 'getErrorPage'])->name('payment.error');
    Route::get('/success', [PaymentController::class, 'getSuccessPage'])->name('payment.success');
});

Route::fallback(function () {
    return redirect()->route('home');
});
