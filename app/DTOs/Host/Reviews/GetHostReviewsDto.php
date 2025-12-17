<?php

namespace App\DTOs\Host\Reviews;

use App\DTOs\Common\AbstractDTO;

class GetHostReviewsDto extends AbstractDTO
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
