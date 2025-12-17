<?php

namespace App\DTOs\User\Booking;

use Carbon\Carbon;
use App\DTOs\Common\AbstractDTO;

class GetBookingDetailsDto extends AbstractDTO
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
