<?php

namespace App\Http\Resources\Api\V1\Guest\Booking;


use App\Http\Resources\Api\V1\Booking\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InitialPaymentResource extends JsonResource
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
            "id"            => $this->resource["id"] ?? null,
            "price"         => (float)($this->resource["price"] ?? null),
            "payment_token" => $this->resource["payment_token"] ?? null,
            "merchant_reference" => $this->resource["merchant_reference"] ?? null,
            "token_name"        => $this->resource["token_name"] ?? null
        ];
    }

}
