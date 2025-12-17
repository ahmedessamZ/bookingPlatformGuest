<?php

namespace App\Notifications\Booking;

use App\Mails\Booking\AdminAllBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class AdminAllBookingNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $booking;
    public $type;

    public function __construct($booking,$type)
    {
        $this->booking = $booking;
        $this->type = $type;
    }
    /**
     * Get the notification's delivery channels.
     *
     * @return array
     */
    public function via(): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return AdminAllBooking
     */
    public function toMail($notifiable): AdminAllBooking
    {
        return (new AdminAllBooking($this->booking,$this->type))->to($notifiable->email);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            //
        ];
    }
}
