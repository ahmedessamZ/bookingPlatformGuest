<?php

namespace App\Notifications\Booking;

use App\Mails\Booking\HostNewBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class HostBookExperienceNotification extends Notification implements ShouldQueue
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
        //disable sms as per client request
        return ['mail','whatsapp'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return HostNewBooking
     */
    public function toMail($notifiable): HostNewBooking
    {
        return (new HostNewBooking($this->booking))->to($notifiable->email);
    }

    public function toSms($notifiable): array
    {
        return [
            'message' => "حجز جديد. راجع وقم بالرد خلال ١٢ ساعة لتجنب الإلغاء التلقائي." ."\n". URL::to('booking-requests'),
            'to' => $notifiable->c_code . $notifiable->phone
        ];
    }

    public function toWhatsapp(): array
    {
        $ContentSid = '';
        return [
            'ContentSid' => $ContentSid ,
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
