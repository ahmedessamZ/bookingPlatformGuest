<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ProfileBookingStatus extends Component
{
    public $bookings;
    public $title;
    public $buttonText;
    public $buttonBg;
    public $statusBg;
    public $statusTextColor;

    /**
     * Create a new component instance.
     */
    public function __construct(
        $title = "History",
        $buttonText = "Write Review",
        $buttonBg = "bg-yellow-500",
        $statusBg = "bg-green-100",
        $statusTextColor = "text-green-700"
    ) {
        $this->title = $title;
        $this->buttonText = $buttonText;
        $this->buttonBg = $buttonBg;
        $this->statusBg = $statusBg;
        $this->statusTextColor = $statusTextColor;

        $this->bookings = [
            [
                'date' => '2024-03-28',
                'status' => 'Completed',
                'image' => 'images/booking2.png',
                'title' => 'Saudi Family Farm in Alth...',
                'details' => '1 Night, 3 Guests',
                'price' => '259'
            ],
            [
                'date' => '2024-03-28',
                'status' => 'Completed',
                'image' => 'images/booking2.png',
                'title' => 'Saudi Family Farm in Alth...',
                'details' => '1 Night, 3 Guests',
                'price' => '259'
            ]
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.general.profile-booking-status', [
            'bookings' => $this->bookings,
            'title' => $this->title,
            'buttonText' => $this->buttonText,
            'buttonBg' => $this->buttonBg,
            'statusBg' => $this->statusBg,
            'statusTextColor' => $this->statusTextColor,
        ]);
    }
}
