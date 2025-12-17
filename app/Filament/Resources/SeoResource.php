<?php

namespace App\Filament\Resources;

use App\Enum\SeoTypes;
use App\Filament\Exports\SeoExporter;
use App\Filament\Resources\SeoResource\Pages;
use App\Models\Seo;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SeoResource extends Resource
{
    protected static ?string $model = Seo::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'CMS';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\Select::make('type')
                        ->options(SeoTypes::class)->required()->searchable(),

                    Forms\Components\TextInput::make('meta_title')->maxLength(50)
                        ->required(),

                    Forms\Components\TextInput::make('meta_title_ar')->maxLength(50)
                        ->required()->label('Meta Title in Arabic'),

                    Forms\Components\Textarea::make('meta_desc')->maxLength(500)
                        ->required()->label('Meta Description'),

                    Forms\Components\Textarea::make('meta_desc_ar')->maxLength(500)
                        ->required()->label('Meta Description in Arabic'),

                    Forms\Components\Textarea::make('meta_key')->maxLength(500)
                        ->required()->label('Meta Keywords'),

                    Forms\Components\RichEditor::make('html_code')
                        ->toolbarButtons([
                            'bold',
                            'bulletList',
                            'h2',
                            'h3',
                            'italic',
                            'link',
                            'orderedList',
                            'redo',
                            'strike',
                            'underline',
                            'undo',
                        ])
                        ->maxLength(500)
                        ->columnSpan(2),
                    Forms\Components\RichEditor::make('html_code_ar')
                        ->toolbarButtons([
                            'bold',
                            'bulletList',
                            'h2',
                            'h3',
                            'italic',
                            'link',
                            'orderedList',
                            'redo',
                            'strike',
                            'underline',
                            'undo',
                        ])
                        ->maxLength(500)
                        ->columnSpan(2)
                ])->columns(2)->columnSpan(2)

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('type')
                    ->label('type')
                    ->formatStateUsing(fn($state) => SeoTypes::tryFrom($state)?->getLabel() ?? '-'),


                Tables\Columns\TextColumn::make('meta_title')
                    ->searchable()->sortable(),

                Tables\Columns\TextColumn::make('meta_desc')->label('Meta Description')
                    ->searchable(),

//                Tables\Columns\TextColumn::make('meta_key')->label('Meta Keywords'),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([]),
            ])->headerActions([
                ExportAction::make()
                    ->exporter(SeoExporter::class)->formats([
                        ExportFormat::Xlsx,
                        ExportFormat::Csv,
                    ])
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
            'index' => Pages\ListSeos::route('/'),
            'edit' => Pages\EditSeo::route('/{record}/edit'),
        ];
    }
}
