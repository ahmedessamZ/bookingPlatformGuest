<?php

namespace App\Enum;

enum DoorType: string
{
    case IN_DOOR = 'IN_DOOR';
    case OUT_DOOR = 'OUT_DOOR';

    public static function getDetails(string $type, string $lang = 'en'): array
    {
        $details = [
            self::IN_DOOR->value => [
                'en' => [
                    'title' => 'Indoor',
                    'description' => 'Any seating that is inside the home or farm.',
                ],
                'ar' => [
                    'title' => 'داخلي',
                    'description' => 'الجلسات داخل المنزل أو المزرعة مثل المجلس والمتحف الداخلي',
                ],
            ],
            self::OUT_DOOR->value => [
                'en' => [
                    'title' => 'Outdoor',
                    'description' => 'Any seating area that is outside in the home garden or in a farm.',
                ],
                'ar' => [
                    'title' => 'خارجي',
                    'description' => 'الجلسات الخارجية عادة تكون في حديقة المنزل أو في المزرعة',
                ],
            ],
        ];

        return $details[$type][strtolower($lang)] ?? [];
    }

    /**
     * Get all enum values as an array.
     *
     * @return array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
