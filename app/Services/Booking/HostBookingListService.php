<?php

namespace App\Services\Booking;

use App\DTOs\Host\Booking\BookingListDto;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Filters\Filters;
use App\Services\User\GetAuthService;

class HostBookingListService
{
    private BookingRepositoryInterface $bookingRepository;
    private BookingListDto $dto;
    private Filters $filters;

    public function __construct(BookingRepositoryInterface $bookingRepository)
    {
        $this->bookingRepository = $bookingRepository;
    }

    public function setDto(BookingListDto $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    /**
     * @param Filters $filters
     * @return HostBookingListService
     */
    public function setFilters(Filters $filters): self
    {
        $this->filters = $filters;
        return $this;
    }

    public function execute()
    {
        $user = (new GetAuthService())->execute();
        return $this->bookingRepository->getHostBookingList($user->id, $this->filters);
    }
}
