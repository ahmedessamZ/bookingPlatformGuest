<?php

namespace App\Filament\Resources\B2bExperienceResource\Pages;

use App\Filament\Resources\B2bExperienceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListB2bExperiences extends ListRecords
{
    protected static string $resource = B2bExperienceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
