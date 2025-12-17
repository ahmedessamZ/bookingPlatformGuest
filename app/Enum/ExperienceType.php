<?php

namespace App\Enum;


enum ExperienceType: int implements HasLabel
{
    case EXPERIENCE = 1;
    case STAY = 2;
    case EXPERIENCE_AND_STAY = 3;

    public function getLabel(): ?string
    {
        return match ($this) {
            self::EXPERIENCE => __('Experience'),
            self::STAY => __('Stay'),
            self::EXPERIENCE_AND_STAY => __('Experience & Stay'),
        };
    }

    public static function getType(bool $is_full_day_enabled, bool $is_day_use_enabled): int
    {
        return (match (true) {
            $is_full_day_enabled && $is_day_use_enabled => self::EXPERIENCE_AND_STAY->value,
            $is_full_day_enabled => self::STAY->value,
            default => self::EXPERIENCE->value,
        });
    }
}
