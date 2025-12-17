<?php

namespace App\Enum;

enum Months: string
{
    case January = 'Jan';
    case February = 'Feb';
    case March = 'Mar';
    case April = 'Apr';
    case May = 'May';
    case June = 'Jun';
    case July = 'Jul';
    case August = 'Aug';
    case September = 'Sep';
    case October = 'Oct';
    case November = 'Nov';
    case December = 'Dec';

    public function getNames(): array
    {
        return match ($this) {
            self::January => ['en' => 'January', 'ar' => 'يناير'],
            self::February => ['en' => 'February', 'ar' => 'فبراير'],
            self::March => ['en' => 'March', 'ar' => 'مارس'],
            self::April => ['en' => 'April', 'ar' => 'ابريل'],
            self::May => ['en' => 'May', 'ar' => 'مايو'],
            self::June => ['en' => 'June', 'ar' => 'يونيو'],
            self::July => ['en' => 'July', 'ar' => 'يوليو'],
            self::August => ['en' => 'August', 'ar' => 'اغسطس'],
            self::September => ['en' => 'September', 'ar' => 'سبتمبر'],
            self::October => ['en' => 'October', 'ar' => 'اكتوبر'],
            self::November => ['en' => 'November', 'ar' => 'نوفمبر'],
            self::December => ['en' => 'December', 'ar' => 'ديسيمبر'],
        };
    }

    public function getAbbreviation(): string
    {
        return $this->value;
    }

    public static function getAllMonths(): array
    {
        return [
            self::January->value,
            self::February->value,
            self::March->value,
            self::April->value,
            self::May->value,
            self::June->value,
            self::July->value,
            self::August->value,
            self::September->value,
            self::October->value,
            self::November->value,
            self::December->value,
        ];
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::January => 'January',
            self::February => 'February',
            self::March => 'March',
            self::April => 'April',
            self::May => 'May',
            self::June => 'June',
            self::July => 'July',
            self::August => 'August',
            self::September => 'September',
            self::October => 'October',
            self::November => 'November',
            self::December => 'December',
        };
    }

    public static function fromShortName(string $month): self
    {
        return match ($month) {
            'Jan' => self::January,
            'Feb' => self::February,
            'Mar' => self::March,
            'Apr' => self::April,
            'May' => self::May,
            'Jun' => self::June,
            'Jul' => self::July,
            'Aug' => self::August,
            'Sep' => self::September,
            'Oct' => self::October,
            'Nov' => self::November,
            'Dec' => self::December,
        };
    }
}
