<?php

namespace App\DTOs\User\Booking;

use App\DTOs\Common\AbstractDTO;
use Illuminate\Support\Str;

class GenerateInitialTokenDto extends AbstractDTO
{

    protected string $bookingId;
    protected string $deviceId;
    protected string $merchantReference;

    final public function toArray(): array
    {
        return [
            "booking_id"            => $this->bookingId,
            "device_id"             => $this->deviceId,
            "merchant_reference"    => $this->merchantReference
        ];
    }

    public function getBookingId(): string
    {
        return $this->bookingId;
    }

    public function getDeviceId(): ?string
    {
        return $this->deviceId;
    }

    public function getMerchantReferenceId(): ?string
    {
        return $this->merchantReference;
    }

    final protected function map(array $data): bool
    {
        $this->bookingId = $data["booking_id"];
        $this->deviceId = $data["device_id"];
        $this->merchantReference = $data["merchant_reference"] ?? "";
        return true;
    }

    public function setMerchantReference($merchant_reference)
    {
        $this->merchantReference = $merchant_reference;
        return $this;
    }
}
