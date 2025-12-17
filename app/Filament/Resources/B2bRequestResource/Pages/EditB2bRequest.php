<?php

namespace App\Filament\Resources\B2bRequestResource\Pages;

use App\Filament\Resources\B2bRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditB2bRequest extends EditRecord
{
    protected static string $resource = B2bRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
