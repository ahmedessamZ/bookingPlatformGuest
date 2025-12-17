<?php

namespace App\Http\Resources\Api\V1\Guest\Booking;


use App\Http\Resources\Api\V1\Booking\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetBookingDatesResource extends JsonResource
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
            'price'=> round((float)$this->price, 2),
        ];
    }

}
