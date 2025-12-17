<?php

namespace App\Http\Resources\Api\V1\Guest\Booking;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class AvailableBookingDateResource extends JsonResource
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
            "date"            => $this["date"],
            "price"           => getPriceByCurrency($this["price"], $request->header('Accept-Currency')),
        ];
    }

}
