<?php

namespace App\Jobs\Api\V1\User\Profile;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Hash;

class ChangePasswordJob implements ShouldQueue
{
    public $request;
    public $user;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($request, $user)
    {
        $this->request = $request;
        $this->user = $user;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle() : Bool
    {
        $user = $this->user;

        if ($user->has_password)
            if (!Hash::check($this->request->old_password, $user->password)) return false;

        return $user->update(["password" => $this->request->password]);

    }

}
