<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LinkResource\Pages;
use App\Filament\Resources\LinkResource\RelationManagers;
use App\Models\Link;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;

class LinkResource extends Resource
{
    protected static ?string $model = Link::class;

    protected static ?string $label = 'Social Media Links';

    protected static ?string $navigationIcon = 'heroicon-o-arrow-trending-up';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(55)
                        ->columnSpan(1)
                        ->label('Name'),

                    Forms\Components\TextInput::make('sort')
                        ->integer()->required()
                        ->maxLength(5)->unique(ignoreRecord: true)
                        ->columnSpan(1),


                    Forms\Components\Textarea::make('icon')
                        ->required()
                        ->maxLength(200)
                        ->hint(new HtmlString('<a href="https://fontawesome.com/" target="_blank">Click to view icons</a>'))
                        ->columnSpan(1)
                        ->label('Fontawesome'),


                    Forms\Components\Select::make('activation')
                        ->boolean()
                        ->options([
                            '1' => 'Active',
                            '0' => 'Inactive',
                        ])
                        ->default('0')
                        ->required()
                        ->label('Status')
                        ->columnSpan(1),
                    Forms\Components\TextInput::make('url')
                        ->required()->activeUrl()
                        ->maxLength(200)
                        ->columnSpan(2),
                ])->columnSpan(2)->columns(2)

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('sort')
                    ->label('Sort')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('url')
                    ->label('url')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\BooleanColumn::make('activation')
                    ->label('Active'),

            ])
            ->filters([
                Tables\Filters\SelectFilter::make('activation')
                    ->label('Status')
                    ->options([
                        '1' => 'Active',
                        '0' => 'Inactive',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([]),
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
            'index' => Pages\ListLinks::route('/'),
            'edit' => Pages\EditLink::route('/{record}/edit'),
        ];
    }
}
