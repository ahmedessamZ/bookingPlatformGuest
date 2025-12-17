<?php

namespace App\Notifications\Booking;

use App\Mails\Booking\BookPaymentGuest;
use App\Mails\Booking\BookPaymentHost;
use App\Enum\UserType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class BookingPaymentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $booking;
    public $type;

    /**
     * Create a new notification instance.
     *
     * @param $booking
     * @param $type
     */
    public function __construct($booking, $type)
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
        return ['mail', 'sms', 'whatsapp'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @
     */
    public function toMail($notifiable)
    {
        if ($this->type == 'guest') {
            return (new BookPaymentGuest("Your Payment Is Completed", $notifiable->user, $this->booking))->to($notifiable->email);

        } else {
            return (new BookPaymentHost("تم تأكيد واتمام عملية الدفع", $notifiable->user, $this->booking))->to($notifiable->email);
        }
    }

    public function toSms($notifiable): array
    {
        if ($this->booking->user->type == UserType::COMPANY->value) {
            $sms_content = "Payment completed. Check your email for details.
            \n
            تم الدفع. راجع بريدك للتفاصيل.";
            $sms_content_host = "تم الدفع بنجاح. راجع بريدك للتفاصيل.";
        } else {
            $sms_content = "Payment completed. Awaiting host response.
            \n
              تم الدفع. بانتظار رد المستضيف.";
            $sms_content_host = "حجز جديد مدفوع. راجع وقم بالرد خلال 12 ساعة لتجنب الإلغاء التلقائي: " . "\n" . URL::to('booking-requests');
            ;
        }
        if ($this->type == 'guest') {
            $msg = $sms_content;
        } else {
            $msg = $sms_content_host;
        }

        return [
            'message' => $msg,
            'to' => $notifiable->c_code . $notifiable->phone
        ];
    }

    public function toWhatsapp($notifiable): array
    {
        if ($this->type == 'host') {
            if ($this->booking->user->type == UserType::COMPANY->value) {
                $ContentSid = '';
                $ContentVariables = [
                    "1" => $this->booking->experience->url,
                    "2" => $this->booking->user->first_name . ' ' . $this->booking->user->last_name,
                    "3" => $this->booking->user->c_code . '-' . $this->booking->user->phone,
                    "4" => $this->booking->user->email,
                ];
            } else {
                $ContentSid = '';
                $ContentVariables = [
                    "1" => URL::to('booking-requests')
                ];
            }

        } elseif ($this->type == 'guest') {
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
        } else {
            $ContentVariables = [];
            $ContentSid = '';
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
