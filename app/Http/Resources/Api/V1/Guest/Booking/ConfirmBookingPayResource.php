<?php

namespace App\Http\Resources\Api\V1\Guest\Booking;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConfirmBookingPayResource extends JsonResource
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
            "transaction_status"            => $this->resource["transaction_status"] ?? null,
        ];
    }

}
