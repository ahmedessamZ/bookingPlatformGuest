<?php

namespace App\Http\Resources\Api\V1\Host\Booking;


use Illuminate\Http\Resources\Json\JsonResource;

class BookingDatesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'date'=> $this->booking_date,
            'price'=> $this->price,
        ];
    }

}
