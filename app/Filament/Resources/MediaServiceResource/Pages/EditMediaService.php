<?php

namespace App\Filament\Resources\MediaServiceResource\Pages;

use App\Filament\Resources\MediaServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMediaService extends EditRecord
{
    protected static string $resource = MediaServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
