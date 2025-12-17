<?php
namespace App\Enum;

enum ActivationTypeEnum: int implements HasLabel
{
    case ACTIVE = 1;
    case IN_ACTIVE = 2;
    case REJECT = 3;

    public function getLabel(): ?string
    {

        return match ($this) {
            self::ACTIVE => 'Approved',
            self::IN_ACTIVE => 'Pending',
            self::REJECT => 'Rejected',
        };
    }
}
