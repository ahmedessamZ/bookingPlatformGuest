<?php

namespace App\Enum;

enum UserActivation :int implements HasLabel
{

    case SUSPEND = 0;
    case ACTIVE = 1;
    case PENDING = 2;
    case COMPLETE_PROFILE = 3;
    case WAITING_APPROVAL = 4;

    public function getLabel(): ?string
    {
        return match ($this) {
            self::SUSPEND => 'Suspended',
            self::ACTIVE => 'Active',
            self::PENDING => 'Pending',
            self::WAITING_APPROVAL => 'Waiting approval',
            self::COMPLETE_PROFILE => 'Complete profile',
        };
    }
}
