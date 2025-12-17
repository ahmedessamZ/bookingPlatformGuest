<?php

namespace App\Http\Resources\website\Bookings;

use App\Traits\HasPagination;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\Website\Bookings\GetBookingResource;

class GetBookingCollection  extends ResourceCollection
{
    use HasPagination;

    private $bookings;
    private $paginated;

    public function __construct($bookings, $paginated = false)
    {
        $this->bookings = $bookings;
        $this->paginated = $paginated;
    }
    public function toArray($request)
    {
        $data = [
            "bookings" =>  GetBookingResource::collection($this->bookings),
        ];

        if ($this->paginated) {
            $data['pagination'] = $this->getPaginationData($this->bookings);
        }
        return $data;
    }
}
