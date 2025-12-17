<?php

namespace App\Enum;

enum BookingType: string implements HasLabel
{
    case DAY_USE = 'day_use';
    case FULL_DAY = 'full_day';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::DAY_USE => 'Experience',
            self::FULL_DAY => 'Stay',
        };
    }

    public static function getTypeText(int $typeNumber): string
    {
        return match ($typeNumber) {
            1 => self::DAY_USE->getLabel(),
            2 => self::FULL_DAY->getLabel(),
            default => self::DAY_USE->getLabel(),
        };
    }
}
