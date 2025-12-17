<?php

namespace App\Mails\Booking;

use App\Enum\UserType;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class GuestBookingAccepted extends Mailable
{
    use Queueable;

    public $user;
    public $booking;

    /**
     * Create a new message instance.
     *
     * @param string $subject
     * @param mixed $user
     * @param $booking
     */
    public function __construct($user, $booking)
    {
        $this->user = $user;
        $this->booking = $booking;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        if ($this->booking->user->type == UserType::COMPANY->value){
            return $this->subject("Your Booking Request Is Accepted")->view('mails.booking.company_booking_accepted',['booking'=>$this->booking,'url' => LaravelLocalization::localizeURL('/my-bookings')]);
        }else{
            return $this->subject("Your Booking Request Is Accepted")->view('mails.booking.guest_booking_accepted',['booking'=>$this->booking,'url' => LaravelLocalization::localizeURL('/my-bookings')]);
        }
    }
}
