<?php

use Illuminate\Support\Facades\Route;

// Middleware constants

// Auth routes
Route::group(['prefix' => 'auth'], function () {
    Route::post('login', [\App\Http\Controllers\Api\V2\User\Auth\LoginUserController::class, 'login'])->middleware("throttle:3,1");
    Route::put('complete-profile', [\App\Http\Controllers\Api\V2\User\Auth\LoginUserController::class, 'completeProfile'])->middleware([AUTH_MIDDLEWARE]);
});
