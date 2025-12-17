<?php

namespace App\Filament\Resources\FavouriteExperienceResource\Pages;

use App\Filament\Resources\FavouriteExperienceResource;
use Filament\Resources\Pages\ListRecords;

class ListFavouriteExperiences extends ListRecords
{
    protected static string $resource = FavouriteExperienceResource::class;

    protected function getActions(): array
    {
        return [];
    }
}
