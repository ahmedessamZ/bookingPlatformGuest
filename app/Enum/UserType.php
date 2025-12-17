<?php

namespace App\Enum;
enum UserType: int implements HasLabel
{
    case USER = 1;
    case HOST = 2;
    case COMPANY = 3;

    public function getLabel(): ?string
    {
        return match ($this) {
            self::USER => 'User',
            self::HOST => 'Host',
            self::COMPANY => 'Company',
        };
    }
}
