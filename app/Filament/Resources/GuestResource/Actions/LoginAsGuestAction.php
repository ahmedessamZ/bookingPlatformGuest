<?php

namespace App\Filament\Resources\GuestResource\Actions;
use App\Models\User;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Auth;

class LoginAsGuestAction
{
    public static function make(): Action
    {
        return Action::make('login_as_guest')
            ->label('Login as Guest')
            ->color('warning')
            ->icon('heroicon-o-arrow-right-circle')
            ->action(function (User $record, Action $action): void {
                Auth::guard('web')->logout();               // log out any current user
                Auth::guard('web')->loginUsingId($record->id);
                $action->redirect(env('LOGIN_AS_GUEST_URL'));
            });
    }
}