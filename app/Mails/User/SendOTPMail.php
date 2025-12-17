<?php

namespace App\Mails\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendOTPMail extends Mailable
{
    use Queueable, SerializesModels;

    public $code;
    public $user;

    /**
     * Create a new message instance.
     *
     * @param string $subject
     * @param mixed $code
     * @param mixed $user
     */
    public function __construct(string $subject, $code, $user)
    {
        $this->subject = $subject;
        $this->code = $code;
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        Log::info("first 3");

        return $this->subject($this->subject)->view('mails.user.otp');
    }
}
