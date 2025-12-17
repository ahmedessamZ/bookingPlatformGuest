<?php

namespace App\Filament\Resources\DynamicCommissionResource\Pages;

use App\Filament\Resources\DynamicCommissionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDynamicCommissions extends ListRecords
{
    protected static string $resource = DynamicCommissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
