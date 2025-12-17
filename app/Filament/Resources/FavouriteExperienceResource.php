<?php

namespace App\Filament\Resources;

use App\Models\Experience;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;
use Filament\Resources\Resource;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use App\Filament\Resources\ExperienceResource;

class FavouriteExperienceResource extends Resource
{
    protected static ?string $model = Experience::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';

    public static function getNavigationLabel(): string
    {
        return 'Favourite Experiences';
    }

    public static function getEloquentQuery(): Builder
    {
        return Experience::query()
            ->select('experiences.*', DB::raw('COUNT(favourables.experience_id) as favorites_count'))
            ->join('favourables', 'favourables.experience_id', '=', 'experiences.id')
            ->groupBy('experiences.id')
            ->orderBy(DB::raw('favorites_count'), 'desc');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title_en')
                    ->label('Experience Title')
                    ->searchable()
                    ->sortable()
                    ->url(fn (Experience $record): string =>
                        ExperienceResource::getUrl('view', ['record' => $record])
                    ),
                Tables\Columns\TextColumn::make('favorites_count')
                    ->label('Total Favorites')
                    ->sortable(),
            ])
            ->defaultSort('favorites_count', 'desc')
            ->filters([])
            ->actions([])
            ->bulkActions([]);
    }

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\FavouriteExperienceResource\Pages\ListFavouriteExperiences::route('/'),
        ];
    }
}
