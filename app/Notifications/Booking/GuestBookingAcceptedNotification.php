<?php

namespace App\Notifications\Booking;

use App\Mails\Booking\GuestBookingAccepted;
use App\Enum\UserType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class GuestBookingAcceptedNotification extends Notification implements ShouldQueue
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
        return ['mail','sms','whatsapp'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return GuestBookingAccepted
     */
    public function toMail($notifiable): GuestBookingAccepted
    {
        return (new GuestBookingAccepted($this->booking->user, $this->booking))->to($notifiable->email);
    }

    public function toSms($notifiable): array
    {
        if ($this->booking->user->type == UserType::COMPANY->value){
            $sms_content = "Booking accepted. Complete payment to confirm."."\n"."تم قبول الحجز. أكمل الدفع للتأكيد."."\n".URL::to('my-bookings');
        }else{
            $sms_content = "Booking accepted by host."."\n"."تم قبول الحجز من المستضيف.";
        }
        return [
            'message' => $sms_content,
            'to' => $notifiable->c_code . $notifiable->phone
        ];
    }

    public function toWhatsapp($notifiable): array
    {        
        if ($this->booking->user->type == UserType::COMPANY->value){
            $ContentVariables = [
                "1" => $this->booking->experience->url,
                "2" => (string) ($this->booking->many_gentlemen + $this->booking->many_ladies + $this->booking->many_children),
                "3" => $this->booking->getFirstDate()
            ];
            if ($notifiable->preferred_language == "arabic"){
                $ContentSid = '';
            } else {
                $ContentSid = '';
            }
        }else{
            $ContentVariables = [];
            $ContentSid = '';
        }

        return [
            'ContentSid' => $ContentSid ,
            'ContentVariables' => $ContentVariables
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
