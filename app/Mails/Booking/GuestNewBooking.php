<?php

namespace App\Mails\Booking;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GuestNewBooking extends Mailable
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
    public function build(): GuestNewBooking
    {
        return $this->subject("Your Booking Is Submitted Successfully")->view('mails.booking.guest_new_booking');
    }
}
