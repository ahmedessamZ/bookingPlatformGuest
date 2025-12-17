<?php

namespace App\Http\Resources\Api\V1\Host\Booking;


use App\Traits\HasPagination;
use Illuminate\Http\Resources\Json\ResourceCollection;

class BookingListCollection  extends ResourceCollection
{
    use HasPagination;

    private $bookings;

    /**
     * @param $bookings
     * @param bool $paginated
     */
    public function __construct($bookings)
    {
        $this->bookings = $bookings;
    }

    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        $data = [
            "experiences" =>  BookingListResource::collection($this->bookings),
            "pagination"    => $this->getPaginationData($this->bookings)
        ];
        return $data;
    }
}
