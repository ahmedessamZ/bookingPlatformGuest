<?php

namespace App\Mails\Experience;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class ExperienceAccepted extends Mailable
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
    public function build(): ExperienceAccepted
    {
        return $this->subject($this->subject)->view('mails.experience.ExperienceAccepted',["experience"=> $this->experience,'url' => LaravelLocalization::localizeURL('/experience/'.$this->experience->unique_id)]);
    }
}
