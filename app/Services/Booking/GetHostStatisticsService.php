<?php

namespace App\Services\Booking;

use App\Repositories\Interfaces\BookingRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class GetHostStatisticsService
{
    private $user;
    private $bookingRepository;

    public function __construct(BookingRepositoryInterface $bookingRepository)
    {
        $this->bookingRepository = $bookingRepository;
    }

    public function setUser(Model $user): self
    {
        $this->user = $user;
        return $this;
    }


    public function execute()
    {
        return $this->bookingRepository->getHostBookingStatistics($this->user->id);
    }
}
