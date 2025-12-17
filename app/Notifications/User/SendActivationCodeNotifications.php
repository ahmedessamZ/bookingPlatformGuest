<?php

namespace App\Notifications\User;

use App\Mails\User\SendOTPMail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SendActivationCodeNotifications extends Notification implements ShouldQueue
{
    use Queueable;

    public $code;
    private $to;

    /**
     * Create a new notification instance.
     *
     * @param mixed $code
     */
    public function __construct($code, $to)
    {
        $this->code = $code;
        $this->to = $to;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        if(!empty($notifiable->email) || !empty($notifiable->temp_email_code)) {
            return ["mail"];
        }
        return [];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return SendOTPMail
     */
    public function toMail($notifiable)
    {

        return (new SendOTPMail("Activation code", $this->code, $notifiable->user))->to($this->to);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
