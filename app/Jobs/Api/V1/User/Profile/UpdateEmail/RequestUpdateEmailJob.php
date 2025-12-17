<?php

namespace App\Jobs\Api\V1\User\Profile\UpdateEmail;

use App\Notifications\User\UpdateEmailOTPNotifications;
use Illuminate\Contracts\Queue\ShouldQueue;

class RequestUpdateEmailJob implements ShouldQueue
{
    private $auth;
    private $email;

    /**
     * Create a new job instance.
     *
     * @param $auth
     * @param $email
     */
    public function __construct($auth, $email)
    {
        $this->auth = $auth;
        $this->email = $email;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $temp_code = generateOtp();

        $this->auth->update(['temp_email_code' => $temp_code]);

        $this->sendNotification($temp_code);
    }

    /**
     * Send notification with OTP
     * @param $code
     */
    private function sendNotification($code)
    {
        try {
        $this->auth->notify(new UpdateEmailOTPNotifications($code, $this->email));
        } catch (\Exception $e) {
            \Log::error('Error sending notification: ' . $e->getMessage(), ['exception' => $e]);
        }
    }
}
