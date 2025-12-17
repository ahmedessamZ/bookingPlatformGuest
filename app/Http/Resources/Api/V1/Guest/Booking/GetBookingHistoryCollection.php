<?php

namespace App\Http\Resources\Api\V1\Guest\Booking;


use App\Http\Resources\Api\V1\Booking\Request;
use App\Traits\HasPagination;
use Illuminate\Http\Resources\Json\ResourceCollection;

class GetBookingHistoryCollection  extends ResourceCollection
{
    use HasPagination;

    private $bookings;
    private $paginated;

    /**
     * @param $bookings
     * @param bool $paginated
     */
    public function __construct($bookings, $paginated = false)
    {
        $this->bookings = $bookings;
        $this->paginated = $paginated;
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
            "experiences" =>  GetBookingHistoryResource::collection($this->bookings),
        ];

        if ($this->paginated) {
            $data['pagination'] = $this->getPaginationData($this->bookings);
        }
        return $data;
    }
}
