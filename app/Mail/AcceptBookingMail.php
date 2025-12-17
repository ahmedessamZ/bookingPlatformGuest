<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use URL;

class AcceptBookingMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $experience;
    public $expires_at;
    public $token;

    /**
     * Create a new message instance.
     *
     * @param string $subject
     * @param mixed $code
     * @param mixed $user
     */
    public function __construct(string $subject, $user, $row)
    {
        $this->subject = $subject;
        $this->user = $user;
        $this->experience = $row->experience;
    }


    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->subject)->view('user::mails.accept_booking');
    }
}
