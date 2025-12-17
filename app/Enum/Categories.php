<?php

namespace App\Enum;

enum Categories: string
{
    case PrivateHouse = 'privateHouse';
    case Villa = 'villa';
    case Farm = 'farm';
    case FoodTour = 'foodTour';

    public function details(): array
    {
        return match ($this) {
            self::PrivateHouse => [
                'en' => ['image' => 'home.png', 'title' => 'Private House'],
                'ar' => ['image' => 'home.png', 'title' => 'منزل خاص'],
            ],
            self::Villa => [
                'en' => ['image' => 'villa.png', 'title' => 'Villa'],
                'ar' => ['image' => 'villa.png', 'title' => 'فيلا'],
            ],
            self::Farm => [
                'en' => ['image' => 'farm.png', 'title' => 'Farm'],
                'ar' => ['image' => 'farm.png', 'title' => 'مزرعه'],
            ],
            self::FoodTour => [
                'en' => ['image' => 'group.png', 'title' => 'Food Tour'],
                'ar' => ['image' => 'group.png', 'title' => 'جولة الطعام'],
            ],
        };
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
