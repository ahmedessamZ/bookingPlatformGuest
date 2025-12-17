<?php

namespace App\Mails\Booking;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminAllBooking extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct($booking,$type)
    {
        $this->booking = $booking;
        $this->type = $type;
    }
    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(): AdminAllBooking
    {
        return $this->subject("admin booking notifications")->view('mails.booking.admin_all_booking')->with(['type'=>$this->type]);
    }
}
