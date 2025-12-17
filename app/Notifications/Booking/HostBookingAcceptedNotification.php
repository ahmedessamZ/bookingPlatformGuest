<?php

namespace App\Notifications\Booking;

use App\Mails\Booking\HostBookingAccepted;
use App\Enum\UserType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class HostBookingAcceptedNotification extends Notification implements ShouldQueue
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
        return ['mail','sms'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return HostBookingAccepted
     */
    public function toMail($notifiable): HostBookingAccepted
    {
        return (new HostBookingAccepted($this->booking->user, $this->booking))->to($notifiable->email);
    }

    public function toSms($notifiable): array
    {
        if ($this->booking->user->type == UserType::COMPANY->value){
            $sms_content_host = "تم قبول الحجز، في انتظار الدفع.";
        }else{
            $sms_content_host = "تم قبول الحجز بنجاح.";
        }
        return [
            'message' => $sms_content_host,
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
