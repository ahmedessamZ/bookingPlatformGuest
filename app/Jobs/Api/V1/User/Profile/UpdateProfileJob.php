<?php

namespace App\Jobs\Api\V1\User\Profile;


use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;

class UpdateProfileJob implements ShouldQueue
{
    protected $allowedInputs = ["first_name", "last_name"];

    public $request;
    public $user;

    /**
     * Create a new job instance.
     *
     * @param $request
     * @param $user
     */
    public function __construct($request, $user)
    {
        $this->request = $request;
        $this->user    = $user;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $data = $this->request->only($this->allowedInputs);

        $this->user->update($data);
        $this->user->setProfilePicture($this->request->profile_picture);

        return $this->user;
    }
}
