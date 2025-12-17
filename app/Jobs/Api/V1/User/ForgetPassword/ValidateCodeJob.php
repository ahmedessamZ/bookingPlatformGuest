<?php

namespace App\Jobs\Api\V1\User\ForgetPassword;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;

class ValidateCodeJob implements ShouldQueue
{
    protected $request;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($request)
    {
        $this->request =$request;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle() : Bool
    {
        $user = null;
        if($this->request->email) {
            $user = User::where("email", $this->request->email)->where("password_reset_code", $this->request->code)->first();
        }
        if($this->request->phone) {
            $user = User::where("phone", $this->request->phone)->where("password_reset_code", $this->request->code)->first();
        }
        return !is_null($user);
    }
}
