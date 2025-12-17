<?php

namespace App\Jobs\Api\V1\User\Profile\UpdatePhone;

use App\Notifications\User\UpdateEmailOTPNotifications;
use Illuminate\Contracts\Queue\ShouldQueue;

class RequestUpdatePhoneJob implements ShouldQueue
{
    private $phone;
    private $auth;

    /**
     * Create a new job instance.
     *
     * @param $auth
     * @param $phone
     */
    public function __construct($auth, $phone)
    {
        $this->auth = $auth;
        $this->phone = $phone;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $temp_code = generateOtp();

        $this->auth->update(['temp_phone_code' => $temp_code]);

        $this->sendNotification($temp_code);

    }

    /**
     * Send notification with OTP
     * @param $code
     */
    private function sendNotification($code)
    {
        try {
        $this->auth->notify(new UpdateEmailOTPNotifications($code, $this->auth->email));
        } catch (\Exception $e) {
            \Log::error('Error sending notification: ' . $e->getMessage(), ['exception' => $e]);
        }
        // $this->auth->notify(new UpdatePhoneOTPNotifications($code, $this->phone));

    }
}
