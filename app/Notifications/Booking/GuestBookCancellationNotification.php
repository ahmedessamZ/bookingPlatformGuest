<?php

namespace App\Notifications\Booking;

use App\Mails\Booking\GuestBookCancellation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class GuestBookCancellationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $booking;
    protected $cancellation_type;

    /**
     * Create a new notification instance.
     *
     * @param $booking
     * @param $cancellation_type
     */
    public function __construct($booking, $cancellation_type)
    {
        $this->booking = $booking;
        $this->cancellation_type = $cancellation_type;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array
     */
    public function via(): array
    {
        return ['mail', 'whatsapp'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return GuestBookCancellation
     */
    public function toMail($notifiable): GuestBookCancellation
    {
        return (new GuestBookCancellation("Booking Is Cancelled", $this->booking, $this->cancellation_type))->to($notifiable->email);
    }

    public function toWhatsapp($notifiable): array
    {
        if ($this->cancellation_type == 'host_accepted') {
            if ($notifiable->preferred_language == 'arabic') {
                $ContentSid = '';
            } else {
                $ContentSid = '';
            }
        } elseif ($this->cancellation_type == 'host_refund') {
            if ($notifiable->preferred_language == 'arabic') {
                $ContentSid = '';
            } else {
                $ContentSid = '';
            }
        } elseif ($this->cancellation_type == 'guest_accepted') {
            if ($notifiable->preferred_language == 'arabic') {
                $ContentSid = '';
            } else {
                $ContentSid = '';
            }
        } elseif ($this->cancellation_type == 'guest_half_refund') {
            if ($notifiable->preferred_language == 'arabic') {
                $ContentSid = '';
            } else {
                $ContentSid = '';
            }
        } elseif ($this->cancellation_type == 'guest_refund') {
            if ($notifiable->preferred_language == 'arabic') {
                $ContentSid = '';
            } else {
                $ContentSid = '';
            }
        } else {
            $ContentSid = '';
        }
        return [
            'ContentSid' => $ContentSid ?? null,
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
