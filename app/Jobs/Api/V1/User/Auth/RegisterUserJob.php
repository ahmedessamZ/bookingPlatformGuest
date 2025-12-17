<?php

namespace App\Jobs\Api\V1\User\Auth;

use App\Enum\UserType;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Contracts\Queue\ShouldQueue;

class RegisterUserJob implements ShouldQueue
{
    protected $request;

    protected $allowedInputs = ['first_name', 'last_name', 'password', 'email', 'phone', 'social_id',
                                'social_type'];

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
     * @param UserRepositoryInterface $user_repository
     * @return User
     */
    public function handle(UserRepositoryInterface $user_repository) :User
    {

        $data = $this->request->only($this->allowedInputs);

        $data['type'] = UserType::USER->value;

        $user = $user_repository->fillAndSave($data);

        $user->setProfilePicture($this->request->profile_picture);

        $device_name = $this->request->get('device_name', 'Login via email & password');

        $user->access_token = $user->createToken($device_name);

        return $user;

    }

}
