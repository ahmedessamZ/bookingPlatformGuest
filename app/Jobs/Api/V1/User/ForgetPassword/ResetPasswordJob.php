<?php

namespace App\Jobs\Api\V1\User\ForgetPassword;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;

class ResetPasswordJob implements ShouldQueue
{
    protected $request;

    /**
     * Create a new job instance.
     *
     * @param $request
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
    public function handle() : Bool
    {
        $user = $this->getUser();

        if (!is_null($user)) {

            if ($user->password_reset_code !== $this->request->code) return false;

            $new_password = $this->request->password;
            $user->update(['password' => $new_password, "password_reset_code" => null]);
            return true;

        }
        return false;



    }

    private function getUser() : ?User
    {
        $user = null;
        if (!empty($this->request->email)) {
            $user = User::where("email" , $this->request->email)->first();
        }

        if (!empty($this->request->phone)) {
            $user = User::where("phone" , $this->request->phone)->first();
        }

        return $user;
    }
}
