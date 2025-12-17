<?php


namespace App\Enum;

enum ContactUsAppType:int implements HasLabel
{
    case INDIVIDUAL = 1;
    case COMPANY = 2;

    public function getLabel(): ?string
    {
        return match ($this) {
            self::INDIVIDUAL => 'individual',
            self::COMPANY => 'company',
        };
    }
}
