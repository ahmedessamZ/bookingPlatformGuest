<?php

namespace App\Repositories\Interfaces;

use App\Models\Booking;
use App\DTOs\Common\AbstractDTO;

interface FeedBackRepositoryInterface extends RepositoryInterface
{

    public function getQuestions(string $booking_id, AbstractDTO $dto);
    public function storeAnswers(Booking $booking, string $user_id,AbstractDTO $dto);

}
