<?php

namespace App\Mails\Booking;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingAutoCancellation extends Mailable
{
    use Queueable, SerializesModels;

    public Booking $booking;
    public string $type;

    /**
     * Create a new message instance.
     *
     * @param $booking
     * @param $type
     */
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
    public function build(): BookingAutoCancellation
    {
        $subject = "Cancellation policy";

        return $this->subject("$subject")->view('mails.booking.booking-auto-cancellation-mail', ['type'=>$this->type,'booking' =>$this->booking]);
    }
}
