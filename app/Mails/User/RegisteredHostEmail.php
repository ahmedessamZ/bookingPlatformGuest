<?php

namespace App\Mails\User;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegisteredHostEmail extends Mailable
{
    use  SerializesModels;

    public $user;

    /**
     * Create a new message instance.
     *
     * @param mixed $user
     */
    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(): RegisteredHostEmail
    {
        return $this->subject('Welcome Dear Host')->view('mails.user.registered_host_email');
    }
}
