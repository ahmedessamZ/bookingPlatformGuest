<?php

namespace App\Enum;

enum GenderType: int implements HasLabel
{
    case MALE = 1;
    case FEMALE = 2;

    public function getLabel(): ?string
    {
        return match ($this) {
            self::MALE => 'Male',
            self::FEMALE => 'Female',
        };
    }

    /**
     * Return an array of integer values for all enum cases.
     * e.g., [1, 2]
     */
    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }
}
