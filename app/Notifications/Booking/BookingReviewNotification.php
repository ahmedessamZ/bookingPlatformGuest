<?php

namespace App\Notifications\Booking;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class BookingReviewNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $experienceUrl;

    /**
     * Create a new notification instance.
     */
    public function __construct($experienceUrl)
    {
        $this->experienceUrl = $experienceUrl;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(): array
    {
        return ["whatsapp"];
    }

    /**
     * Get the WhatsApp representation of the notification.
     */
    public function toWhatsapp($notifiable): array
    {
        if ($notifiable->preferred_language == "arabic") {
            $ContentSid = '';
        } else {
            $ContentSid = '';
        }

        $ContentVariables = [
            "1" => $this->experienceUrl,
        ];

        return [
            'ContentSid' => $ContentSid,
            'ContentVariables' => $ContentVariables,
        ];
    }
}