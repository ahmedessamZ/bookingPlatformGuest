<?php

namespace App\DTOs\User\Booking;

use App\DTOs\Common\AbstractDTO;

class CreateBookingFeedBackQuestionsDto extends AbstractDTO
{
    protected array $answers;

    /**
     * @return array
     */
    public function getAnswers(): array
    {
        return $this->answers;
    }

    /**
     * @return array
     */
    final public function toArray(): array
    {
        return [];
    }

    final protected function map(array $data): bool
    {
        $this->answers = $data['answers'];
        return true;
    }


}
