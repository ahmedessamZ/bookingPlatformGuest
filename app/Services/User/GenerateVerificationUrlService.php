<?php

namespace App\Services\User;

use Filament\Notifications\Auth\VerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;

class GenerateVerificationUrlService
{
    protected ?Model $user;
    public function execute(): void
    {
        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(30),
            ['id' => $this->user->id, 'hash' => sha1($this->user->email)]
        );
        $verifyEmail = new VerifyEmail();
        $verifyEmail->url = $url;
        $this->user->notify($verifyEmail);
    }

    public function setUser(?Model $user): self
    {
        $this->user = $user;
        return $this;
    }

}
