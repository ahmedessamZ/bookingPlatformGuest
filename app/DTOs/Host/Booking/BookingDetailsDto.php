<?php

namespace App\DTOs\Host\Booking;

use Carbon\Carbon;
use App\DTOs\Common\AbstractDTO;

class BookingDetailsDto extends AbstractDTO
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
