<?php

namespace App\Filament\Resources\MediaServiceResource\Pages;

use App\Filament\Resources\MediaServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMediaServices extends ListRecords
{
    protected static string $resource = MediaServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
