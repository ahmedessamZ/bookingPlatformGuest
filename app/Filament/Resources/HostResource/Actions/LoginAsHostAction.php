<?php

namespace App\Filament\Resources\HostResource\Actions;
use App\Models\User;
use Filament\Tables\Actions\Action;
class LoginAsHostAction
{
    public static function make(): Action
    {
        return Action::make('login_as_host')
            ->label('Login as Host')
            ->color('warning')
            ->icon('heroicon-o-arrow-right-circle')
            ->url(function (User $record): string {

                // Create new token
                $token = $record->createToken('admin-login-as')->plainTextToken;

                // Get base URL from .env
                $loginAsHostUrl = env('LOGIN_AS_HOST_URL');

                // Return the full URL
                return "{$loginAsHostUrl}?access_token={$token}";
            })
            ->openUrlInNewTab(); // This explicitly sets target="_blank"


    }
}

