<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SliderResource\Pages;
use App\Models\Slider;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SliderResource extends Resource
{
    protected static ?string $model = Slider::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'CMS';

    public static function canCreate(): bool
    {
        return static::getModel()::count() === 0;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()->maxLength(55)->label('Title en')
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('title_ar')
                        ->required()->maxLength(50)
                        ->columnSpan(1),

                    Forms\Components\Textarea::make('description_en')
                        ->required()->maxLength(255)
                        ->label('Description en')
                        ->columnSpan(1),
                    Forms\Components\Textarea::make('description_ar')
                        ->required()->maxLength(255)
                        ->label('Description ar')
                        ->columnSpan(1),
                    Forms\Components\TextInput::make('tag_en')
                        ->required()->maxLength(50)
                        ->label('Tag en')
                        ->columnSpan(1),
                    Forms\Components\TextInput::make('tag_ar')
                        ->required()->maxLength(50)
                        ->label('Tag ar')
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('sort')
                        ->required()->minLength(0)->notIn(['0'])->integer()
                        ->unique(ignoreRecord: true)->columnSpan(1),

                    Forms\Components\Select::make('activation')
                        ->boolean()
                        ->options([
                            '1' => 'Active',
                            '0' => 'Inactive',
                        ])
                        ->default('0')->required()
                        ->label('Status')->columnSpan(1),

                    Forms\Components\SpatieMediaLibraryFileUpload::make('images')
                        ->collection('images')->required()->columnSpan(2)
                        ->multiple()
                        ->label('Images')
                ])->columnSpan(2)->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\SpatieMediaLibraryImageColumn::make('image')
                    ->collection('images')
                    ->label('Images'),

                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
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
            'index' => Pages\ListSliders::route('/'),
            'create' => Pages\CreateSlider::route('/create'),
            'edit' => Pages\EditSlider::route('/{record}/edit'),
        ];
    }
}
