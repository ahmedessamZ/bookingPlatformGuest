<?php

namespace App\DTOs\User\Booking;

use App\DTOs\Common\AbstractDTO;

class GetBookingFeedBackQuestionsDto extends AbstractDTO
{
    /**
     * @return array
     */
    final public function toArray(): array
    {
        return [];
    }

    final protected function map(array $data): bool
    {
        return true;
    }


}
