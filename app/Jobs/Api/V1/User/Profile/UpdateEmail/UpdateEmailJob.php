<?php

namespace App\Jobs\Api\V1\User\Profile\UpdateEmail;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;

class UpdateEmailJob implements ShouldQueue
{
    private $user;
    private $email;

    /**
     * Create a new job instance.
     *
     * @param $user
     * @param $email
     */
    public function __construct(User $user, $email)
    {
        $this->user = $user;
        $this->email = $email;
    }

    /**
     * Execute the job.
     *
     * @return User
     */
    public function handle()
    {
        $this->user->update([
            'temp_email_code' => null,
            'email' => $this->email
        ]);

        return $this->user;
    }
}
