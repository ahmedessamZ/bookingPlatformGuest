<?php

namespace App\Enum;

enum CurrencyType: string
{
    case SAR = 'SAR';
    case USD = 'USD';
    case YEN = 'YEN';
    case CNY = 'CNY';

    public static function getCurrencyTranslation(?string $currency, string $lang = 'en'): string
    {
        $translations = [
            'en' => [
                self::SAR->value => 'SR',
                self::USD->value => 'US',
                self::YEN->value => 'JY',
                self::CNY->value => 'CNY',
            ],
            'ar' => [
                self::SAR->value => 'رس',
                self::USD->value => 'US',
                self::YEN->value => 'ين',
                self::CNY->value => 'CNY',
            ],
        ];

        return $translations[$lang][strtoupper($currency)] ?? 'Unknown Currency';
    }
}
