<?php

namespace App\Jobs\Api\V1\User\Auth;

use App\Models\User;
use App\Repositories\Repository;
use Illuminate\Contracts\Queue\ShouldQueue;

class SocialMediaLoginUserJob implements ShouldQueue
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
     * @return User|null
     */
    public function handle() : ?User
    {
        $auth = User::where("social_type", $this->request->social_type)
                    ->where("social_id", $this->request->social_id)
                    ->first();
        if($auth){
            $device_name = $this->request->get('device_name', 'Login via email & password');

            $auth->access_token =  $auth->createToken($device_name);
            return $auth;
        }
        return null;
    }
}
