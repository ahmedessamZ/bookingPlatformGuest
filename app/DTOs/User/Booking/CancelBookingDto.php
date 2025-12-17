<?php

namespace App\DTOs\User\Booking;

use App\DTOs\Common\AbstractDTO;

class CancelBookingDto extends AbstractDTO
{

    protected string $bookingId;
    protected ?string $note;

    final public function toArray(): array
    {
        return [
            "bookingId"        => $this->bookingId,
            "note"             => $this->note
        ];
    }

    public function getBookingId(): string
    {
        return $this->bookingId;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    final protected function map(array $data): bool
    {
        $this->bookingId = $data["booking_id"];
        $this->note = getIfSet($data, 'note');
        return true;
    }

    public function getCancellerBy()
    {
        return "user";
    }
}
