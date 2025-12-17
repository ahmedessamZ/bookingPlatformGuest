<?php

namespace App\Enum;

use App\Models\User;
use Illuminate\Support\Facades\Log;

enum OtpCode: int
{
    case DEFAULT_CODE = 1234;

    /**
     * Generate OTP code based on environment.
     */
    public static function generate($userId): int
    {
        return
            (config('app.env') !== 'production' || self::handleWhiteListedUser($userId))
            ? self::DEFAULT_CODE->value
            : rand(1000, 9000);
    }

    private static function handleWhiteListedUser($userId)
    {
        try {
            $user = User::find($userId);
            return (($user->email && in_array(strtolower($user->email), explode(",", env("OTP_WHITELIST_EMAIL")))) ||
                ($user->phone && in_array($user->phone, explode(",", env("OTP_WHITELIST_PHONE")))));
        }catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return false;
        }
    }
}
