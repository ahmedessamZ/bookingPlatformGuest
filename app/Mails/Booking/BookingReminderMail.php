<?php

namespace App\Mails\Booking;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingReminderMail extends Mailable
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
    public function build(): BookingReminderMail
    {
        $subject = "Booking Reminder";

        return $this->subject("$subject")->view('mails.booking.booking-reminder-mail', ['type'=>$this->type,'booking' =>$this->booking]);
    }
}
