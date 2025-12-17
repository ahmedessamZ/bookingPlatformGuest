<?php

namespace App\Jobs\Api\V1\User\Auth;

use App\Enum\UserType;
use App\Models\User;
use App\Repositories\Repository;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;

class LoginUserJob implements ShouldQueue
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
    public function handle() :?User
    {
        if($this->request->has('email')) {
            $auth = Auth::attempt([
                'email'    => $this->request->email,
                'password' => $this->request->password,
                'type' => UserType::USER->value
            ]);
        } else {
            $auth = Auth::attempt([
                'phone'    => $this->request->phone,
                'password' => $this->request->password,
                'type' => UserType::USER->value
            ]);
        }
        if($auth) {
            $auth = Auth::user();
            $device_name = $this->request->get('device_name', 'Login via email & password');
            $auth->access_token = $auth->createToken($device_name);
            return $auth;
        }
        return null;
    }
}
