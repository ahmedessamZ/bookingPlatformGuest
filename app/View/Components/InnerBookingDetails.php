<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class InnerBookingDetails extends Component
{
    public array $hostInfo;
    public string $status;
    public string $statusColor;
    public array $dates;
    public array $extraServices;
    public array $location;
    public array $host;
    public array $specialRequests;
    public array $hostNotes;
    public array $paymentDetails;

    public function __construct()
    {
        $this->hostInfo = [
            'image' => '/images/bookingdetails.webp',
            'title' => 'Abrar\'s Home Experience',
            'location' => 'Riyadh',
            'price' => 259,
            'rating' => 4.6
        ];

        $this->status = 'Waiting for payment';
        $this->statusColor = 'yellow';

        $this->dates = [
            'range' => '8 - 12 January 2024'
        ];

        $this->extraServices = [
            'Cleaning',
            'Shisha'
        ];

        $this->location = [
            'image' => '/images/mappayment.webp',
            'address' => 'Dehran, 23 Aly Omar st.'
        ];

        $this->host = [
            'image' => '/images/person.webp',
            'name' => 'Abrar Aly',
            'role' => 'Host'
        ];

        $this->specialRequests = [
            'Hosting only women',
            'Smoking inside the home is prohibited'
        ];

        $this->hostNotes = [
            'Please ensure that a vegetarian breakfast is provided.',
            'Could you arrange for an extra bed in the room for our child?'
        ];

        $this->paymentDetails = [
            'dates' => [
                ['date' => '2024-11-26', 'price' => 20],
                ['date' => '2024-11-27', 'price' => 40]
            ],
            'persons' => 2,
            'subtotal' => 200,
            'services' => [
                ['name' => 'Cleaning fee', 'price' => 4],
                ['name' => 'Service fee', 'price' => 4]
            ],
            'promoDiscount' => 10,
            'total' => 90
        ];
    }

    public function render(): View|Closure|string
    {
        return view('components.general.inner-booking-details');
    }
}
