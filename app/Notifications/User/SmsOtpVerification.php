<?php

namespace App\Notifications\User;


use App\Broadcasting\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class SmsOtpVerification extends Notification implements ShouldQueue
{
    use Queueable;

    private $code;
    private $to;

    /**
     * Create a new notification instance.
     *
     * @param $code
     * @param $to
     */
    public function __construct($code, $to)
    {
        $this->code = $code;
        $this->to = $to;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['sms'];
    }

    public function toSms()
    {
        return [
            'message' => "Your code: $this->code",
            'to' => $this->to
        ];
    }
}
