<?php

namespace App\Enum;

enum NumberPeopleTypes: string
{
    case SOLO = 'solo';
    case COUPLE = 'couple';
    case SMALL_GROUP = 'small_group';
    case MEDIUM_GROUP = 'medium_group';
    case LARGE_GROUP = 'large_group';

    public function getTitle(string $lang = 'en'): string
    {
        return match ($this) {
            self::SOLO => $lang === 'ar' ? 'منفرد' : 'solo',
            self::COUPLE => $lang === 'ar' ? 'ثنائي' : 'couple',
            self::SMALL_GROUP => $lang === 'ar' ? 'مجموعة صغيرة' : 'small group',
            self::MEDIUM_GROUP => $lang === 'ar' ? 'مجموعة متوسطة' : 'medium group',
            self::LARGE_GROUP => $lang === 'ar' ? 'مجموعة كبيرة' : 'large group',
        };
    }
}
