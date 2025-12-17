<?php

namespace App\Mails\Experience;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ExperienceRejected extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $experience;

    /**
     * Create a new message instance.
     *
     * @param string $subject
     * @param mixed $user
     * @param $experience
     */
    public function __construct(string $subject, $user, $experience)
    {
        $this->subject = $subject;
        $this->user = $user;
        $this->experience = $experience;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->subject)->view('mails.experience.ExperienceRejected',["experience"=>$this->experience]);
    }
}
