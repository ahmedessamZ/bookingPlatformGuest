<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactInformationResource\Pages;
use App\Models\ContactInformation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactInformationResource extends Resource
{
    protected static ?string $model = ContactInformation::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema(
                $form->model->key == "location"
                    ?
                    [
                        Forms\Components\TextInput::make('key')->disabled()->columnSpanFull(),
                        Forms\Components\TextInput::make('latitude')
                            ->label('Latitude')
                            ->numeric()
                            ->required()
                            ->afterStateHydrated(function (Forms\Components\TextInput $component, $state, $record) {
                                $component->state($record->value ? explode(",", $record->value)[0] : null);
                            })
                            ->afterStateUpdated(function ($state, callable $set, Forms\Get $get) {
                                $set('value', $state . ',' . $get('longitude'));
                            })
                            ->disabled()
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('longitude')
                            ->label('Longitude')
                            ->numeric()
                            ->required()
                            ->disabled()
                            ->afterStateHydrated(function (Forms\Components\TextInput $component, $state, $record) {
                                $component->state($record->value ? explode(",", $record->value)[1] : null);
                            })
                            ->afterStateUpdated(function ($state, callable $set, Forms\Get $get) {
                                $set('value', $get('latitude') . ',' . $state);
                            })
                            ->columnSpan(1),
                        Forms\Components\Field::make('map')
                            ->label('Location')
                            ->columnSpan(2)
                            ->view('filament.forms.components.map', [
                                'lat' => explode(",", $form->model->value)[0] ?? 24.7136,
                                'lng' => explode(",", $form->model->value)[1] ?? 24.7136,
                            ])
                        ,
                        Forms\Components\Hidden::make('value')
                            ->dehydrated(true)
                            ->required(),
                    ]
                    :
                    [
                        Forms\Components\TextInput::make('key')->disabled(),
                        Forms\Components\TextInput::make('value'),
                    ],
            );
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('key'),

                Tables\Columns\TextColumn::make('value'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactInformation::route('/'),
            'edit' => Pages\EditContactInformation::route('/{record}/edit'),
        ];
    }
}
