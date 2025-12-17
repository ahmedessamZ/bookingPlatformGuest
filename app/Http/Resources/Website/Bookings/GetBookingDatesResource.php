<?php

namespace App\Http\Resources\Website\Bookings;

use Illuminate\Http\Resources\Json\JsonResource;

class GetBookingDatesResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'date'=> $this->booking_date,
            'price'=> $this->price,
        ];
    }

}
