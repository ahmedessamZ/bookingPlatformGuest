<?php

namespace App\Jobs\Api\V1\User\ForgetPassword;

use App\Models\User;
use App\Notifications\User\SendForgetPasswordCodeNotifications;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendForgetPasswordCodeJob implements ShouldQueue
{
    protected $request;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($request)
    {
        $this->request = $request;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle() : ?User
    {
        $user = null;
        if ($this->request->has("email") && !empty($this->request->email)) {
            $user = User::where("email" , $this->request->email)->first();
        }
        elseif ($this->request->has("phone") && !empty($this->request->phone)) {
            $user = User::where("phone" , $this->request->phone)->first();
        }
        if (!empty($user)){
            if ($user->activation == 0) return null;

            $reset_password_code = $this->generateForgetPasswordCode();
            $user->update(["password_reset_code" => $reset_password_code]);
            try {
            $user->notify(new SendForgetPasswordCodeNotifications($reset_password_code));
            } catch (\Exception $e) {
                \Log::error('Error sending notification: ' . $e->getMessage(), ['exception' => $e]);
            }

            return $user ;
        }
        return null;

    }

    protected function generateForgetPasswordCode () : string
    {
        return generateOtp();
    }
}
