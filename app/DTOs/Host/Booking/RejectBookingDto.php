<?php

namespace App\DTOs\Host\Booking;

use App\DTOs\Common\AbstractDTO;

class RejectBookingDto extends AbstractDTO
{

    protected string $bookingId;
    protected ?string $note;

    protected ?string $isAdminReject;

    final public function toArray(): array
    {
        return [
            "bookingId"        => $this->bookingId,
            "note"             => $this->note,
            "is_admin_reject"  => $this->isAdminReject,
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

    public function getIsAdminReject(): ?string
    {
        return $this->isAdminReject;
    }


    final protected function map(array $data): bool
    {
        $this->bookingId = $data["booking_id"];
        $this->note = getIfSet($data, 'note');
        $this->isAdminReject = getIfSet($data, 'is_admin_reject');
        return true;
    }

    public function getCancellerBy(): string
    {
        return $this->isAdminReject ? 'admin' : 'host';
    }
}
