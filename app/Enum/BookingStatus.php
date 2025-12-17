<?php

namespace App\Enum;

enum BookingStatus: string
{
    // Define the string statuses
    case NEW = 'new';
    case PENDING = 'pending';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';
    case PAID = 'paid';
    case CANCEL = 'cancel';
    case COMPLETED = 'completed';

    /**
     * Get the integer status based on the string status.
     *
     * @param BookingStatus $status
     * @return int
     */
    public static function getStatus(string $status): int
    {
        return match ($status) {
            self::NEW->value => 1,
            self::PENDING->value => 2,
            self::ACCEPTED->value => 3,
            self::REJECTED->value => 4,
            self::PAID->value => 5,
            self::CANCEL->value => 6,
            self::COMPLETED->value => 7,
            default => 2, // Default to 'PENDING' status
        };
    }

    /**
     * Get the mapping of current booking statuses.
     *
     * @return array
     */
    public static function mappingCurrentBookingStatus(): array
    {
        return [
            self::NEW->value,
            self::PENDING->value,
            self::ACCEPTED->value,
            self::PAID->value,
        ];
    }

    public static function getStatusName(int $status): string
    {
        return match ($status) {
            1 => self::NEW->value,
            2 => self::PENDING->value,
            3 => self::ACCEPTED->value,
            4 => self::REJECTED->value,
            5 => self::PAID->value,
            6 => self::CANCEL->value,
            7 => self::COMPLETED->value,
            default => self::PENDING->value, // Default to 'PENDING' status
        };
    }


    /**
     * Get the mapping of past booking statuses.
     *
     * @return array
     */
    public static function mappingPastBookingStatus(): array
    {
        return [
            self::COMPLETED->value,
            self::CANCEL->value,
            self::REJECTED->value,
        ];
    }

    /**
     * Get the mapping of past booking statuses.
     *
     * @return array
     */
    public static function hostMappingPastBookingStatus(): array
    {
        return [
            self::COMPLETED->value,
            self::CANCEL->value,
            self::REJECTED->value,
        ];
    }

    /**
     * Get the mapping of approved booking statuses.
     *
     * @return array
     */
    public static function hostMappingApprovedBookingStatus(): array
    {
        return [
            self::ACCEPTED->value,
        ];
    }

    /**
     * Get the mapping of pending booking statuses.
     *
     * @return array
     */
    public static function hostMappingPendingBookingStatus(): array
    {
        return [
            self::PENDING->value,
            self::PAID->value,
        ];
    }
}
