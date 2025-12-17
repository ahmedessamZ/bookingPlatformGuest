<?php

namespace App\Notifications\Booking;

use App\Mails\Booking\GuestNewBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class GuestCompanyPendingBookExperienceNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $booking;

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
        return ['mail','sms'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return GuestNewBooking
     */
    public function toMail($notifiable): GuestNewBooking
    {
        return (new GuestNewBooking($this->booking))->to($notifiable->email);
    }

    public function toSms($notifiable): array
    {
        return [
            'message' => "Booking sent. You'll be notified once confirmed.\nتم إرسال الحجز، سيتم إشعارك عند التأكيد.",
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
