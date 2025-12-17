<?php

namespace App\Enum;

enum PreferredTime: string
{
    case MORNING = 'morning';
    case AFTERNOON = 'afternoon';
    case EVENING = 'evening';

    public function getStartTime(): string
    {
        return match ($this) {
            self::MORNING => '06:00',
            self::AFTERNOON => '12:00',
            self::EVENING => '17:00',
        };
    }

    public function getEndTime(): string
    {
        return match ($this) {
            self::MORNING => '11:59',
            self::AFTERNOON => '16:59',
            self::EVENING => '23:59',
        };
    }

    public function getTitleEn(): string
    {
        return match ($this) {
            self::MORNING => 'morning',
            self::AFTERNOON => 'Afternoon',
            self::EVENING => 'evening',
        };
    }

    public function getTitleAr(): string
    {
        return match ($this) {
            self::MORNING => 'صباحا',
            self::AFTERNOON => 'ظهرا',
            self::EVENING => 'مساءا',
        };
    }

    public function getTitle(string $lang = 'en'): string
    {
        return match ($this) {
            self::MORNING => $lang === 'ar' ? 'صباحا' : 'morning',
            self::AFTERNOON => $lang === 'ar' ? 'ظهرا' : 'Afternoon',
            self::EVENING => $lang === 'ar' ? 'مساءا' : 'evening',
        };
    }

    public function getVal(): string
    {
        return $this->value;
    }
}
