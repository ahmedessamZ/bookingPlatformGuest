<?php

namespace App\Notifications\Booking;

use App\Mails\Booking\BookingReminderMail;
use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class BookingReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Booking $booking;
    protected string $type;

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
        return ["mail", "whatsapp"];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return BookingReminderMail|null
     */
    public function toMail($notifiable): ?BookingReminderMail
    {
        if ($this->type == 'guest') {
            return (new BookingReminderMail($this->booking, $this->type))->to($notifiable->email);
        }
        return null;
    }

    public function toWhatsapp($notifiable): array
    {
        if ($this->type == 'host') {
            $ContentSid = '';
            $ContentVariables = [
                "1" => $this->booking->experience->url,
                "2" => $this->booking->getFirstDate(),
                "3" => $this->booking->user->first_name . ' ' . $this->booking->user->last_name,
                "4" => $this->booking->user->c_code . '-' . $this->booking->user->phone,
                "5" => $this->booking->user->email,
            ];
        } elseif ($this->type == 'guest') {
            $ContentVariables = [
                "1" => $this->booking->experience->url,
                "2" => $this->booking->getFirstDate(),
                "3" => (string) ($this->booking->many_gentlemen + $this->booking->many_ladies + $this->booking->many_children),
                "4" => $this->booking->experience->user->first_name . ' ' . $this->booking->experience->user->last_name,
                "5" => $this->booking->experience->user->c_code . '-' . $this->booking->experience->user->phone,
                "6" => $this->booking->experience->user->email,
                "7" => "https://www.google.com/maps?q=" . $this->booking->experience->lat . "," . $this->booking->experience->long,
            ];
            if ($notifiable->preferred_language == "arabic") {
                $ContentSid = '';
            } else {
                $ContentSid = '';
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
