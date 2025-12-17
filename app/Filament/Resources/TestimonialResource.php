<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-m-face-smile';

    protected static ?string $navigationGroup = 'CMS';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\TextInput::make('name')->label('Name en')
                        ->required()
                        ->maxLength(100)
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('name_ar')
                        ->required()
                        ->maxLength(100)
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('title')
                        ->required()->label('Title en')
                        ->maxLength(100)
                        ->columnSpan(1),

                      Forms\Components\TextInput::make('title_ar')
                          ->required()
                          ->maxLength(100)
                          ->columnSpan(1),

                    Forms\Components\Textarea::make('description')
                        ->required()->label('Description en')
                        ->maxLength(65535)
                        ->columnSpan(2),

                    Forms\Components\Textarea::make('description_ar')
                        ->required()
                        ->maxLength(65535)
                        ->columnSpan(2),

                    Forms\Components\Select::make('activation')
                        ->boolean()
                        ->options([
                            '1' => 'Activate',
                            '0' => 'Suspended',
                        ])->default(0)
                        ->required()
                        ->label('Activation')
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('sort')
                        ->required()->integer()
                        ->maxLength(100)
                        ->columnSpan(1)->unique(ignoreRecord: true),

//                    Forms\Components\Select::make('experience_id')
//                        ->relationship('experience', 'title_en')
//                        ->options(fn () => Experience::pluck('title_en', 'id')->toArray())
//                        ->required()->searchable()
//                        ->label('Experience')
//                        ->columnSpan(2),



                    Forms\Components\SpatieMediaLibraryFileUpload::make('image')
                        ->collection('testimonials')->required()->maxSize(10000)
                        ->label('Testimonial Image')->columnSpan(2)
//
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

                Tables\Columns\SpatieMediaLibraryImageColumn::make('image')
                    ->collection('testimonials')
                    ->label('Image'),


                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('experience')
                    ->label('Experience Name')
                    ->getStateUsing(fn ($record) => $record->title ),


                Tables\Columns\BooleanColumn::make('activation')
                    ->label('Active'),
            ])->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('activation')
                    ->label('Status')
                    ->options([
                        '1' => 'Active',
                        '0' => 'Suspended',
                    ]),
                Tables\Filters\SelectFilter::make('experience_id')
                    ->label('experience')
                    ->relationship('experience', 'title_en'),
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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
