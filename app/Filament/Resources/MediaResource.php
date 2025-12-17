<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MediaResource\Pages;
use App\Models\Media;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MediaResource extends Resource
{
    protected static ?string $model = Media::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'CMS';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make()->schema([

                    Forms\Components\TextInput::make('title_ar')
                        ->label('Title Arabic')
                        ->required()
                        ->maxLength(55)
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('title_en')
                        ->label('Title English')
                        ->required()
                        ->maxLength(55)
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('video_url')
                        ->required()
                        ->maxLength(255)->activeUrl()
                        ->columnSpan(2),

                    Forms\Components\Textarea::make('description_ar')
                        ->label('Description Arabic')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan(1),

                    //  english description
                    Forms\Components\Textarea::make('description_en')
                        ->label('Description English')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan(1),

                    Forms\Components\RichEditor::make('content_ar')
                        ->label('Content Arabic')
                        ->required()
                        ->columnSpan(1),

                    Forms\Components\RichEditor::make('content_en')
                        ->label('Content English')
                        ->required()
                        ->columnSpan(1),

                    Forms\Components\SpatieMediaLibraryFileUpload::make('logo')
                        ->collection('logo')
                        ->disk(config('filesystems.default'))
                        ->required()
                        ->columnSpan(2)
                        ->label('Logo'),

                    Forms\Components\SpatieMediaLibraryFileUpload::make('media_image')
                        ->collection('media_image')
                        ->disk(config('filesystems.default'))
                        ->required()
                        ->columnSpan(2)
                        ->label('Media Image'),

                    Forms\Components\Select::make('activation')
                        ->boolean()
                        ->options([
                            '1' => 'Active',
                            '0' => 'Suspend'
                        ])
                        ->default('0')->required()->columnSpan(2),

                ])->columnSpan(2)->columns(2)

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\SpatieMediaLibraryImageColumn::make('logo')
                    ->collection('logo')
                    ->label('Logo'),

                Tables\Columns\TextColumn::make('title_en')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\BooleanColumn::make('activation')
                    ->label('Active'),

            ])->defaultSort('created_at', 'desc')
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
                Tables\Actions\DeleteAction::make(),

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
            'index' => Pages\ListMedia::route('/'),
            'create' => Pages\CreateMedia::route('/create'),
            'edit' => Pages\EditMedia::route('/{record}/edit'),
        ];
    }
}
