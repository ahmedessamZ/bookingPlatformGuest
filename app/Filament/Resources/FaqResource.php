<?php

namespace App\Filament\Resources;

use App\Enum\AppTypes;
use App\Enum\FaqTypes;
use App\Filament\Resources\FaqResource\Pages;
use App\Models\Faq;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationGroup = 'CMS';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([

                    Forms\Components\TextInput::make('question_en')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan(2),

                    Forms\Components\TextInput::make('question_ar')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan(2),

                    Forms\Components\RichEditor::make('answer_en')
                        ->required()->maxLength(65535)->columnSpan(2),

                    Forms\Components\RichEditor::make('answer_ar')
                        ->required()->maxLength(65535)->columnSpan(2),

                    Forms\Components\Select::make('app_type')->label('App Type')
                        ->options(
                            collect(AppTypes::cases())
                                ->mapWithKeys(fn($case) => [$case->value => $case->getLabel()])
                                ->toArray())->required(),

                    Forms\Components\Select::make('slug')->label('Page Name')
                        ->options(FaqTypes::class)->required()->searchable(),

                    Forms\Components\Select::make('activation')
                        ->boolean()
                        ->options([
                            '1' => 'Active',
                            '0' => 'Inactive',
                        ])->default('0')
                        ->required()->label('Status'),

                ])->columnSpan(2)->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('question_en')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('slug')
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
                        '0' => 'Suspended',
                    ]),
                Tables\Filters\SelectFilter::make('slug')
                    ->label('Page Name')
                    ->options(collect(FaqTypes::cases())->mapWithKeys(fn($case) => [
                        $case->value => $case->getLabel(),
                    ])->toArray())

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
            'index' => Pages\ListFaqs::route('/'),
            'create' => Pages\CreateFaq::route('/create'),
            'edit' => Pages\EditFaq::route('/{record}/edit'),
        ];
    }
}
