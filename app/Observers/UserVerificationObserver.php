<?php

namespace App\Observers;

use App\Enum\UserVerificationTypes;
use App\Enum\UserVerificationActions;
use App\Models\UserVerification;
use App\Notifications\User\SendActivationCodeNotifications;
use App\Notifications\User\SmsOtpVerification;
use Illuminate\Support\Facades\Log;

class UserVerificationObserver
{
    /**
     * Handle the UserVerification "created" event.
     */
    public function created(UserVerification $userVerification): void
    {
        //for reset password
        if($userVerification->type == null && $userVerification->action == null){
            return;
        }

        try {
            $user = $userVerification->user;
            if ($userVerification->type == UserVerificationTypes::EMAIL->value) {
                if($userVerification->action == UserVerificationActions::UPDATE_EMAIL->value){
                    $user->notify(new SendActivationCodeNotifications($userVerification->otp,$user->temp_email_code));
                }else{
                    $user->notify(new SendActivationCodeNotifications($userVerification->otp,$user->email));
                }
            }else {
                if($userVerification->action == UserVerificationActions::UPDATE_PHONE->value){
                    $user->notify(new SmsOtpVerification($userVerification->otp, $user->temp_phone_code.$user->temp_phone));
                }else{
                    $user->notify(new SmsOtpVerification($userVerification->otp, $user->c_code.$user->phone));
                }
            }
        } catch (\Exception $e) {
            Log::error('Error sending notification: ' . $e->getMessage(), ['exception' => $e]);
        }
    }

    /**
     * Handle the UserVerification "updated" event.
     */
    public function updated(UserVerification $userVerification): void
    {
        //
    }

    /**
     * Handle the UserVerification "deleted" event.
     */
    public function deleted(UserVerification $userVerification): void
    {
        //
    }

    /**
     * Handle the UserVerification "restored" event.
     */
    public function restored(UserVerification $userVerification): void
    {
        //
    }

    /**
     * Handle the UserVerification "force deleted" event.
     */
    public function forceDeleted(UserVerification $userVerification): void
    {
        //
    }
}
