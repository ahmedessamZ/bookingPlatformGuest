<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AboutUsResource\Pages;
use App\Filament\Resources\AboutUsResource\RelationManagers;
use App\Models\AboutUs;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AboutUsResource extends Resource
{
    protected static ?string $model = AboutUs::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $label = 'About Us';

    protected static ?string $navigationLabel = 'About Us';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([

                Forms\Components\TextInput::make('title_en')
                    ->required()
                    ->maxLength(250)
                    ->columnSpan(1),

                Forms\Components\TextInput::make('title_ar')
                    ->required()
                    ->maxLength(250)
                    ->columnSpan(1),

                Forms\Components\RichEditor::make('description_en')->required()
                ->columnSpan(2)->maxLength(65535),

                Forms\Components\RichEditor::make('description_ar')->required()
                                    ->columnSpan(2)->maxLength(65535),

                Forms\Components\TextInput::make('sort')
                    ->required()->minLength(0)->notIn(['0'])->integer()
                    ->unique(ignoreRecord: true)->columnSpan(1),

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

                    Forms\Components\SpatieMediaLibraryFileUpload::make('image')
                        ->collection('about-us')->required()->columnSpan(2)
                        ->label('Image')
                    ])->columnSpan(2)->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('sort')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\SpatieMediaLibraryImageColumn::make('image')
                    ->collection('about-us')
                    ->label('Image'),

                Tables\Columns\TextColumn::make('title_en')
                    ->searchable()
                    ->sortable(),


                Tables\Columns\BooleanColumn::make('activation')
                    ->label('Active'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('activation')
                    ->label('Status')
                    ->options([
                        '1' => 'Active',
                        '0' => 'Inactive',
                    ]),
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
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
            'index' => Pages\ListAboutUs::route('/'),
            'edit' => Pages\EditAboutUs::route('/{record}/edit'),
        ];
    }
}
