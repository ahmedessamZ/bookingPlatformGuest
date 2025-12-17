<?php

namespace App\Services\Booking;

use App\DTOs\User\Booking\GetBookingDetailsDto;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class GetBookingDetailsService
{
    private BookingRepositoryInterface $bookingRepository;
    private GetBookingDetailsDto $dto;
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

    public function setDto(GetBookingDetailsDto $dto): self
    {
        $this->dto = $dto;
        return $this;
    }


    public function execute()
    {
        $booking = $this->bookingRepository->findWithRate(auth('api')->user()->id, $this->booking_id);

        if (!$booking) throw new NotFoundHttpException('Booking Not found');

        return $booking;
    }
}
