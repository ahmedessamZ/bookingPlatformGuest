<?php

namespace App\Services\Feedback;

use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Repositories\Interfaces\FeedBackRepositoryInterface;
use App\DTOs\Common\AbstractDTO;
use App\Services\User\GetAuthService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CreateBookingFeedbackQuestionsService
{

    private FeedBackRepositoryInterface $feedBackRepository;
    private AbstractDTO $dto;
    private string $booking_id;
    private BookingRepositoryInterface $bookingRepository;

    public function __construct(
        BookingRepositoryInterface  $bookingRepository,
        FeedBackRepositoryInterface $feedBackRepository)
    {
        $this->bookingRepository = $bookingRepository;
        $this->feedBackRepository = $feedBackRepository;
    }

    public function setDto(AbstractDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function setBookingId(string $booking_id): self
    {
        $this->booking_id = $booking_id;
        return $this;
    }

    public function execute()
    {
        $user = (new GetAuthService())->execute();

        $booking = $this->bookingRepository->checkUserBookingExists($user->id, $this->booking_id);

        if (!$booking) throw new NotFoundHttpException('Booking Not found');

        return $this->feedBackRepository->storeAnswers($booking, $user->id, $this->dto);
    }
}
