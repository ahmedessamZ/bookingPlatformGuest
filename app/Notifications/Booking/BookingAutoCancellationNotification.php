<?php

namespace App\Notifications\Booking;

use App\Mails\Booking\BookingAutoCancellation;
use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class BookingAutoCancellationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Booking $booking;
    protected string $type;

    /**
     * Create a new notification instance.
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
     * Get the notification's delivery channels.
     *
     * @return array
     */
    public function via(): array
    {
        return ["mail"];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return BookingAutoCancellation
     */
    public function toMail($notifiable): BookingAutoCancellation
    {
        return (new BookingAutoCancellation($this->booking,$this->type))->to($notifiable->email);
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
