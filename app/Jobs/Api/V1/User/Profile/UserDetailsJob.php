<?php

namespace App\Jobs\Api\V1\User\Profile;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Request;
use App\Models\User;

class UserDetailsJob implements ShouldQueue
{
    protected $request;

    /**
     * Create a new job instance.
     *
     * @param Request $request
     */
    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle() :User
    {
        $user = $this->request->user();
        return $user;
    }
}
