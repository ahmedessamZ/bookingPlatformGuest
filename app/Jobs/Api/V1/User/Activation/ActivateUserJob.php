<?php

namespace App\Jobs\Api\V1\User\Activation;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Enum\UserActivation;

class ActivateUserJob implements ShouldQueue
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
        $code = $this->request->code;
        $user = $this->request->user();

        if ($user->activation != UserActivation::ACTIVE->value && $user->activation == $code){
            $user->update(['activation'=>UserActivation::ACTIVE->value]);
            return $user;
        }
        return null;
    }
}
