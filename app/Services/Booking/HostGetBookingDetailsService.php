<?php

namespace App\Services\Booking;

use App\DTOs\User\Booking\GetBookingDetailsDto;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class HostGetBookingDetailsService
{
    private BookingRepositoryInterface $bookingRepository;
    private string $booking_id;

    public function __construct(BookingRepositoryInterface $bookingRepository)
    {
        $this->bookingRepository = $bookingRepository;
    }

    public function setBookingId(string $booking_id): self
    {
        $this->booking_id = $booking_id;
        return $this;
    }

    public function execute()
    {
        $booking = $this->bookingRepository->findWithRateByHostId(auth('api')->id(), $this->booking_id);
        if (!$booking) throw new NotFoundHttpException('Booking Not found');
        return $booking;
    }
}
