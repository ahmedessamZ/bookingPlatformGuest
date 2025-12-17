<?php

namespace App\Enum;

enum BookingStatusEnum: string implements HasLabel
{

    case NEW = 'new';
    case PENDING = 'pending';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';
    case PAID = 'paid';
    case CANCEL = 'cancel';
    case COMPLETED = 'completed';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::NEW => 'New',
            self::PENDING => 'pending',
            self::ACCEPTED => 'Accepted',
            self::REJECTED => 'Rejected',
            self::PAID => 'Paid',
            self::CANCEL => 'Canceled',
            self::COMPLETED => 'Completed',
        };
    }
}
