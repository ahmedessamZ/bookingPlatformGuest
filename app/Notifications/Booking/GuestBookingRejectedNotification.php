<?php

namespace App\Notifications\Booking;

use App\Mails\Booking\GuestBookingRejected;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class GuestBookingRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $booking;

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
        return ['mail', 'sms', 'whatsapp'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return GuestBookingRejected
     */
    public function toMail($notifiable): GuestBookingRejected
    {
        return (new GuestBookingRejected($this->booking))->to($notifiable->email);
    }

    public function toSms($notifiable): array
    {
        return [
            'message' => "Booking rejected. Check other options. \n تم رفض الحجز. تصفح خيارات أخرى.",
            'to' => $notifiable->c_code . $notifiable->phone
        ];
    }

    public function toWhatsapp($notifiable): array
    {
        if ($notifiable->preferred_language == "arabic") {
            $ContentSid = '';
        } else {
            $ContentSid = '';
        }
        return [
            'ContentSid' => $ContentSid,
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
