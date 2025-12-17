<?php

namespace App\Mails\Booking;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class HostNewBooking extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct($booking)
    {
        $this->booking = $booking;
    }
    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(): HostNewBooking
    {
        return $this->subject("طلب حجز جديد")->view('mails.booking.host_new_booking')->with(['booking'=>$this->booking]);
    }
}
