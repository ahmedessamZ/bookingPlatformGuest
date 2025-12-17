<?php

namespace App\Jobs\Api\V1\User\Activation;

use App\Enum\UserActivation;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\User;
use App\Notifications\User\SendOTPNotifications;

class SendOtpActivationCodeJob implements ShouldQueue
{
    protected $user;
    protected $auto_activate;

    /**a
     * Create a new job instance.
     *
     * @param User $user
     * @param bool $auto_activate
     */
    public function __construct(User $user, $auto_activate = false)
    {
        $this->user = $user;
        $this->auto_activate = $auto_activate;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle() :User
    {
        $user = $this->getUser();

        $code = $this->generateActivationCode();

        $user->update(["activation" => $code]);

        if(!$this->auto_activate)
            $this->sendReminder($user, $code);

        return $this->returnUpdatedModel($code);
    }

    /**
     * make copy of user object then remove access_token
     * to avoid update access_token column and this no exsit in users table
     */
    private function getUser() :User
    {
        $user = clone $this->user;
        if($user->access_token) {
            unset($user->access_token);
        }
        return $user;
    }

    /**
     * Update model with activation code
     */
    private function returnUpdatedModel($code) :User
    {
        $this->user->activation = $code;
        return $this->user;
    }

    /**
     * Generate token
     */
    private function generateActivationCode() :string
    {
        if($this->auto_activate)
            return UserActivation::ACTIVE->value;
        return generateOtp();
    }

    /**
     * Send notification with OTP
     * @param User $user
     * @param string|integer $code
     */
    private function sendReminder($user, $code)
    {
        try {
        $user->notify(new SendOTPNotifications($code,$user->email));
        } catch (\Exception $e) {
            \Log::error('Error sending notification: ' . $e->getMessage(), ['exception' => $e]);
        }
    }
}
