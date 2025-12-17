<?php

namespace App\Events;

use App\Models\Booking;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AfterCancelBooking
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $booking;
    public $cancellation_type;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Booking $booking, $cancellation_type)
    {
        $this->booking = $booking;
        $this->cancellation_type = $cancellation_type;
    }

}
