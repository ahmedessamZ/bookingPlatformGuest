<?php

namespace App\Notifications\User;

use App\Mails\User\RegisteredGuestEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class RegisteredGuestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Get the notification's delivery channels.
     *
     * @return array
     */
    public function via(): array
    {
        return ['mail', 'sms'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return RegisteredGuestEmail
     */
    public function toMail($notifiable): RegisteredGuestEmail
    {
        return (new RegisteredGuestEmail($notifiable))->to($notifiable->email);
    }

    public function toSms($notifiable): array
    {
        return [
            'message' => "Welcome! Thanks for registering. \n
مرحبا! شكرا للتسجيل.              ",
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
