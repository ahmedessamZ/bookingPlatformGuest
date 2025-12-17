<?php

namespace App\Enum;

use Illuminate\Database\Eloquent\Relations\Relation;

enum NotificationType: string
{
    case ADMIN = 'admin';
    case BOOKING_DETAILS = 'booking_details';
    case EXPERIENCE_DETAILS = 'experience_details';

    /**
     * Get the morph map for notification types.
     *
     * @return array
     */
    public static function getMorphs(): array
    {
        return [
            // self::PROPERTY->value => Property::class,
        ];
    }

    /**
     * Build the morph map for notification types.
     *
     * @return void
     */
    public static function buildMorph(): void
    {
        Relation::morphMap(self::getMorphs());
    }
}
