<?php

namespace App\Mails\Booking;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GuestBookCancellation extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $cancellation_type;

    /**
     * Create a new message instance.
     *
     * @param string $subject
     * @param $booking
     * @param $cancellation_type
     */
    public function __construct(string $subject, $booking,$cancellation_type)
    {
        $this->subject = $subject;
        $this->booking = $booking;
        $this->cancellation_type = $cancellation_type;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(): GuestBookCancellation
    {
        return $this->subject($this->subject)->view('mails.booking.GuestBookCancellation',['type' => $this->cancellation_type , 'booking' => $this->booking]);
    }
}
