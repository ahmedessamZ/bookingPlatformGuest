<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NotificationResource\Pages\PushNotification;
use App\Models\Notification;
use Filament\Resources\Resource;

class NotificationResource extends Resource
{
    protected static ?string $model = Notification::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getPages(): array
    {
        return [
            'index' => PushNotification::route('/'),
        ];
    }
}
