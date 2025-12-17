<?php

namespace App\Filament\Resources;

use App\Filament\Resources\B2bExperienceResource\Pages;
use App\Filament\Resources\B2bExperienceResource\RelationManagers;
use App\Models\B2bExperience;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Enum\B2bEnum;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use FilamentTiptapEditor\TiptapEditor;

class B2bExperienceResource extends Resource
{
    protected static ?string $model = B2bExperience::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'CMS';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('B2b Experience')
                    ->schema([
                        Forms\Components\TextInput::make('title_en')
                            ->label('Title in English')
                            ->required(),
                        Forms\Components\TextInput::make('title_ar')
                            ->label('Title in Arabic')
                            ->required(),
                        
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->columnSpanFull()
                            ->helperText('Warning: Changing the slug will break any existing links to this article.')
                            ->prefix(url('/b2b/') . '/')
                            ->hint('URL Preview')
                            ->hintColor('gray'),

                        // Forms\Components\RichEditor::make('description_en')
                        //     ->label('Description in English')
                        //     ->required()
                        //     ->columnSpan(2)
                        //     ->maxLength(65535),
                        // Forms\Components\RichEditor::make('description_ar')
                        //     ->label('Description in Arabic')
                        //     ->required()
                        //     ->columnSpan(2)
                        //     ->maxLength(65535),
                        TiptapEditor::make('description_en')->disableBubbleMenus()->columnSpanFull(),
                        TiptapEditor::make('description_ar')->disableBubbleMenus()->columnSpanFull(),
                        Forms\Components\Select::make('type')
                            ->options(collect(B2bEnum::cases())->mapWithKeys(fn($case) => [$case->value => $case->getLabel()]))
                            ->label('Type')
                            ->afterStateHydrated(function ($state, ?B2bExperience $record) {
                                return $record?->type?->value ?? null;
                            })
                            ->required(),
                        Forms\Components\Select::make('activation')
                            ->options([
                                '1' => 'Active',
                                '0' => 'Inactive',
                            ])
                            ->default(fn (?B2bExperience $record) => $record?->activation ?? 'active')
                            ->label('Activation')
                            ->required(),
                        Forms\Components\TextInput::make('sort')
                            ->numeric()
                            ->minValue(1)
                            ->default(0),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Media')
                    ->schema([
                        Forms\Components\SpatieMediaLibraryFileUpload::make('image')
                            ->collection('b2b-image')
                            ->label('Image')
                            ->image()
                            ->required()
                            ->columnSpan(2),
                        Forms\Components\SpatieMediaLibraryFileUpload::make('cover')
                            ->collection('b2b-cover')
                            ->label('Cover')
                            ->imageCropAspectRatio('3:2')
                            ->image()
                            ->required()
                            ->columnSpan(2),
                    ])
                    ->columns(1),
            ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sort')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('title_en')
                    ->label('Title in English')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->sortable()
                    ->searchable()
                    ->formatStateUsing(fn ($state) => B2bEnum::tryFrom($state)?->getLabel() ?? '-'),
                Tables\Columns\ToggleColumn::make('activation')
                    ->label('Activation')
                    ->onColor('success')
                    ->offColor('danger')
                    ->sortable(),
                Tables\Columns\SpatieMediaLibraryImageColumn::make('image')->collection('b2b-image')->label('Image'),
                Tables\Columns\SpatieMediaLibraryImageColumn::make('cover')->collection('b2b-cover')->label('Cover'),
            ])->filters([
                //
            ])->headerActions([
                //
            ])->actions([
                //
            ])->bulkActions([
                //
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    //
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
            'index' => Pages\ListB2bExperiences::route('/'),
            'create' => Pages\CreateB2bExperience::route('/create'),
            'edit' => Pages\EditB2bExperience::route('/{record}/edit'),
        ];
    }
}
