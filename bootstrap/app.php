<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        channels: __DIR__ . '/../routes/channels.php',
        health: '/up',
        then: function () {
            \Illuminate\Support\Facades\Route::prefix('api/v1')->middleware("api")->group(base_path('routes/user_api.php'));
            \Illuminate\Support\Facades\Route::prefix('api/v2')->middleware("api")->group(base_path('routes/user_api_v2.php'));
            \Illuminate\Support\Facades\Route::prefix('api/v1/host')->middleware("api")->group(base_path('routes/host_api.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->appendToGroup("api", [\App\Http\Middleware\AppLocalization::class]);
        $middleware->appendToGroup("api", "throttle:global");
        $middleware->appendToGroup("web", [\App\Http\Middleware\WebLocalization::class]);
        $middleware->validateCsrfTokens(except: [
            '/payment-callback',
            '/payment/merchantPageReturn'
        ]);
        $middleware->alias([
            "completed_profile"  => \App\Http\Middleware\CompleteProfileMiddleware::class,
            'localize' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
            'localizationRedirect' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
            'localeSessionRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
            'localeCookieRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
            'localeViewPath' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
