<?php

namespace App\Filament\Resources\B2bExperienceResource\Pages;

use App\Filament\Resources\B2bExperienceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditB2bExperience extends EditRecord
{
    protected static string $resource = B2bExperienceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
