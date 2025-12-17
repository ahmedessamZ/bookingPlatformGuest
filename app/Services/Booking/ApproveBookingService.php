<?php

namespace App\Services\Booking;

use App\DTOs\Host\Booking\BookingListDto;
use App\Enum\BookingStatus;
use App\Events\AfterApproveBooking;
use App\Models\Booking;
use App\Models\User;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Filters\Filters;
use App\Services\User\GetAuthService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class ApproveBookingService
{
    private Booking $booking;
    private Model $user;
    private BookingRepositoryInterface $bookingRepository;

    public function __construct(BookingRepositoryInterface $bookingRepository)
    {
        $this->bookingRepository = $bookingRepository;
    }

    public function setBooking(Booking $booking): self
    {
        $this->booking = $booking;
        return $this;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function execute()
    {
        $user = (new GetAuthService())->execute();
        Log::info("[ApproveBookingService] Authenticated user retrieved", ['user_id' => $user->id]);

        abort_if($this->booking->experience->user_id != $user->id, Response::HTTP_FORBIDDEN,  __('unauthorized'));
        abort_if(!$this->canAcceptBooking($this->booking), Response::HTTP_BAD_REQUEST, __("cannot_reject"));

        $booking = $this->bookingRepository->approve($this->booking->id, $this->user->id);

        try {
            AfterApproveBooking::dispatch($booking);
        }catch (\Exception $exception) {
            Log::error($exception->getMessage(), $exception->getTrace());
        }

        return $booking;
    }

    public function canAcceptBooking($booking)
    {
        return (Carbon::today()->lessThanOrEqualTo($booking->getFirstDate()) || $booking->user->isCompany()) && in_array($booking->status, [
                BookingStatus::PENDING->value,
                BookingStatus::PAID->value,
            ]);
    }
}
