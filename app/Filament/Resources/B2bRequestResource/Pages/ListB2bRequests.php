<?php

namespace App\Filament\Resources\B2bRequestResource\Pages;

use App\Filament\Resources\B2bRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListB2bRequests extends ListRecords
{
    protected static string $resource = B2bRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
