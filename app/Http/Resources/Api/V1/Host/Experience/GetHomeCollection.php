<?php

namespace App\Http\Resources\Api\V1\Host\Experience;

use App\Http\Resources\Api\V1\Guest\Experience\GetCategoryResource;
use App\Http\Resources\Api\V1\Guest\Experience\GetExperienceResource;
use App\Http\Resources\Api\V1\Host\Booking\GetHomeBookingResource;
use App\Traits\HasPagination;
use Illuminate\Http\Resources\Json\ResourceCollection;


class GetHomeCollection extends ResourceCollection
{
    use HasPagination;
    private  $statistics;
    private $pendingBookings;
    private $hasNotifications;
    private $paginated;

    /**
     * @param $statistics
     * @param $experiences
     * @param      * @param $hasNotifications
     */
    public function __construct($statistics, $pendingBookings,  $hasNotifications, $paginated = false)
    {
        $this->statistics = $statistics;
        $this->paginated = $paginated;
        $this->pendingBookings = $pendingBookings;
        $this->hasNotifications = $hasNotifications;
    }
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {

        $data = [
            "statistics" => $this->statistics,
            "bookings" => GetHomeBookingResource::collection($this->pendingBookings),
            "has_notifications" => $this->hasNotifications,
        ];

        return $data;
    }
}
