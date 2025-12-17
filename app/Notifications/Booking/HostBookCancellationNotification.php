<?php

namespace App\Notifications\Booking;

use App\Mails\Booking\HostBookCancellation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class HostBookCancellationNotification extends Notification implements ShouldQueue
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
    public function __construct($booking,$cancellation_type)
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
        return ['mail','whatsapp'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return HostBookCancellation
     */
    public function toMail($notifiable): HostBookCancellation
    {
        return (new HostBookCancellation("Booking Is Cancelled", $this->booking,$this->cancellation_type))->to($notifiable->email);
    }

    public function toWhatsapp(): array
    {
        if ($this->cancellation_type == 'host_accepted') {
            $ContentSid = '';
            $ContentVariables = [
                "1" => $this->booking->booking_ref
            ];
        } elseif ($this->cancellation_type == 'guest_accepted') {
                $ContentSid = '';
                $ContentVariables = [];
        }
       elseif ($this->cancellation_type == 'guest_refund') {
               $ContentSid = '';
               $ContentVariables = [
                   "1" => $this->booking->booking_ref
               ];
       }
        elseif ($this->cancellation_type == 'guest_half_refund') {
                $ContentSid = '';
                $ContentVariables = [
                    "1" => $this->booking->booking_ref
                ];
        }
       elseif ($this->cancellation_type == 'host_refund') {
               $ContentSid = '';
               $ContentVariables = [];
       }
        //disable this whatsapp template for now as per client request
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
