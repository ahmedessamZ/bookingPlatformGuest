<?php

namespace App\Notifications\Booking;

use App\Mails\Booking\HostBookingRejected;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class HostBookingRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $booking;

    /**
     * Create a new notification instance.
     *
     * @param $booking
     */
    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array
     */
    public function via(): array
    {
        //disable sms as per client request
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return HostBookingRejected
     */
    public function toMail($notifiable): HostBookingRejected
    {
        return (new HostBookingRejected($this->booking))->to($notifiable->email);
    }

    public function toSms($notifiable): array
    {
        return [
            'message' => "تم رفض الحجز.",
            'to' => $notifiable->c_code . $notifiable->phone
        ];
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
