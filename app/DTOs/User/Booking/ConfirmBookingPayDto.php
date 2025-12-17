<?php

namespace App\DTOs\User\Booking;

use App\DTOs\Common\AbstractDTO;

class ConfirmBookingPayDto extends AbstractDTO
{

    protected string $bookingId;
    protected string $transactionId;
    protected ?string $token_name;

    final public function toArray(): array
    {
        return [
            "booking_id"        => $this->bookingId,
            "transaction_id"    => $this->transactionId,
            "token_name"        => $this->token_name
        ];
    }

    public function getBookingId(): string
    {
        return $this->bookingId;
    }

    public function getTransactionId(): ?string
    {
        return $this->transactionId;
    }

    public function getTokenName(): ?string
    {
        return $this->token_name;
    }

    final protected function map(array $data): bool
    {
        $this->bookingId = $data["booking_id"];
        $this->transactionId = $data["transaction_id"];
        $this->token_name = $data["token_name"] ?? null;
        return true;
    }
}
