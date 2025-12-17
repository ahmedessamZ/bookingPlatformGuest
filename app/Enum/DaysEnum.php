<?php
namespace App\Enum;

enum DaysEnum: int implements HasLabel
{
    case Sunday = 0;
    case Monday = 1;
    case Tuesday = 2;
    case Wednesday = 3;
    case Thursday = 4;
    case Friday = 5;
    case Saturday = 6;

    public function getLabel(): ?string
    {

        return match ($this) {
            self::Sunday => 'Sunday',
            self::Monday => 'Monday',
            self::Tuesday => 'Tuesday',
            self::Wednesday => 'Wednesday',
            self::Thursday => 'Thursday',
            self::Friday => 'Friday',
            self::Saturday => 'Saturday',
        };
    }

    public static function allDays(): array
    {
        return [
            self::Sunday->value,
            self::Monday->value,
            self::Tuesday->value,
            self::Wednesday->value,
            self::Thursday->value,
            self::Friday->value,
            self::Saturday->value,
        ];
    }
}
