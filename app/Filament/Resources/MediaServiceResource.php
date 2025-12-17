<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MediaServiceResource\Pages;
use App\Filament\Resources\MediaServiceResource\RelationManagers;
use App\Models\MediaService;
use Filament\Forms;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\DB;

class MediaServiceResource extends Resource
{
    protected static ?string $model = MediaService::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Settings';

    public static function form(Form $form): Form
    {
        return $form->schema(function (MediaService $record) use ($form) {
            $formData =[];
            $formData[] = Forms\Components\TextInput::make('key')->columnSpan(2)->disabled();

            if ($record->key == 'media_description_en' || $record->key == 'media_description_ar'){
                $formData[] = Forms\Components\RichEditor::make('value')->columnSpan(2);

            }elseif ($record->key == 'media_image'){

                $formData[] = Forms\Components\SpatieMediaLibraryFileUpload::make('media_image')
                    ->collection('media')->required()
                    ->label('Image')->columnSpan(2);

                ImageColumn::make('media_image')->defaultImageUrl(url('/images/placeholder.png'));
            }
            else
            {
                $formData[] = Forms\Components\TextInput::make('value');
            }

            return $formData;
        });

    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')
 ])
            ->filters([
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

    public static function mutateFormDataBeforeSave(array $data): array
    {
        MediaService::where('key', 'title_en')
            ->update(['value' => $data['title']]);
        MediaService::where('key', 'media_description_en')
            ->update(['value' => $data['title']]);

        MediaService::where('key', 'media_title_en')
            ->update(['value' => $data['description']]);

        return $data;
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
            'index' => Pages\ListMediaServices::route('/'),
            'edit' => Pages\EditMediaService::route('/{record}/edit'),
        ];
    }
}
