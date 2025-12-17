<?php

namespace App\Mail;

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
        return $this->subject('Welcome Dear Host')->view('user::mails.registered_host_email');
    }
}
