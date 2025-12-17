<?php

namespace App\Enum;

enum MediaOptions: string
{
    // Thumbnail conversion option
    case THUMBNAIL_CONVERSION = 'thumb';

    // Image types as a static method
    public static function images(): array
    {
        return [
            'image/png',
            'image/jpg',
            'image/jpeg',
        ];
    }
}
