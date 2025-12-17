<?php

namespace App\Services\Booking;

use App\DTOs\User\Booking\GetBookingDetailsDto;
use App\DTOs\User\Booking\GetBookingHistoryDto;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Services\Experience\GetExperiencesService;
use App\Filters\Filters;
use App\Services\User\GetAuthService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class GetBookingHistoryService
{
    private BookingRepositoryInterface $bookingRepository;
    private GetBookingHistoryDto $dto;
    private Filters $filters;

    public function __construct(BookingRepositoryInterface $bookingRepository)
    {
        $this->bookingRepository = $bookingRepository;
    }

    public function setDto(GetBookingHistoryDto $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    /**
     * @param Filters $filters
     * @return GetBookingHistoryService
     */
    public function setFilters(Filters $filters): self
    {
        $this->filters = $filters;
        return $this;
    }

    public function execute()
    {
        $user = (new GetAuthService())->execute();
        return $this->bookingRepository->getUserBookingHistory($user->id, $this->filters);
    }
}
