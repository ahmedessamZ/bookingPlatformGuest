<?php

namespace App\Notifications\Booking;

use App\Enum\UserType;
use App\Mails\Booking\GuestNewBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class GuestBookExperienceNotification extends Notification implements ShouldQueue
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
        return ['mail', 'sms', 'whatsapp'];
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
            'message' => "Booking sent. You'll be notified once confirmed. \n
تم إرسال الحجز. ستصلك رسالة عند التأكيد.               ",
            'to' => $notifiable->c_code . $notifiable->phone
        ];
    }

    public function toWhatsapp($notifiable): array
    {
        if ($this->booking->user->type == UserType::COMPANY->value) {
            $ContentVariables = [
                "1" => $this->booking->experience->url,
                "2" => $this->booking->booking_ref,
                "3" => $this->booking->experience->user->first_name . ' ' . $this->booking->experience->user->last_name,
                "4" => $this->booking->experience->user->c_code . '-' . $this->booking->experience->user->phone,
                "5" => $this->booking->experience->user->email,
                "6" => "https://www.google.com/maps?q=" . $this->booking->experience->lat . "," . $this->booking->experience->long,
            ];
            if ($notifiable->preferred_language == "arabic") {
                $ContentSid = '';
            } else {
                $ContentSid = '';
            }
        } else {
            $ContentVariables = [];
            if ($notifiable->preferred_language == "arabic") {
                $ContentSid = '';
            } else {
                $ContentSid = '';
            }
        }

        return [
            'ContentSid' => $ContentSid,
            'ContentVariables' => $ContentVariables,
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
