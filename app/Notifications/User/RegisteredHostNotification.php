<?php

namespace App\Notifications\User;

use App\Mails\User\RegisteredHostEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class RegisteredHostNotification extends Notification implements ShouldQueue
{
    use Queueable;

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
     * @return RegisteredHostEmail
     */
    public function toMail($notifiable): RegisteredHostEmail
    {
        return (new RegisteredHostEmail($notifiable))->to($notifiable->email);
    }

    public function toSms($notifiable): array
    {
        return [
            'message' => 'مرحبا! يمكنك الآن إضافة تجربتك.',
            'to' => $notifiable->c_code . $notifiable->phone
        ];
    }

    public function toWhatsapp(): array
    {
        $ContentSid = '';
        return [
            'ContentSid' => $ContentSid ,
            'ContentVariables' => [
                "1" => "https://Booking.com/en/faq"
            ]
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
