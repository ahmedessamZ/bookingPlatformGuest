<?php

namespace App\Mails\Booking;

use App\Enum\UserType;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookPaymentGuest extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $booking;

    /**
     * Create a new message instance.
     *
     * @param string $subject
     * @param mixed $user
     * @param $booking
     */
    public function __construct(string $subject, $user, $booking)
    {
        $this->subject = $subject;
        $this->user = $user;
        $this->booking = $booking;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(): BookPaymentGuest
    {
        if ($this->booking->user->type == UserType::COMPANY->value){
            return $this->subject($this->subject)->view('mails.booking.book_payment_company',["booking"=>$this->booking]);
        }else{
            return $this->subject($this->subject)->view('mails.booking.book_payment_guest',["booking"=>$this->booking]);
        }
    }
}
