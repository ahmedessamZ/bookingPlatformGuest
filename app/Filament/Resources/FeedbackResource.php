<?php

namespace App\Filament\Resources;

use App\Enum\ActivationTypes;
use App\Enum\FeedbackQuestionsTypes;
use App\Filament\Resources\FeedbackResource\Pages;
use App\Models\FeedbackQuestion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FeedbackResource extends Resource
{
    protected static ?string $model = FeedbackQuestion::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Experiences';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\TextInput::make('question_en')
                        ->required()->columnSpan(1)
                        ->maxLength(65535),

                    Forms\Components\TextInput::make('question_ar')
                        ->required()->columnSpan(1)
                        ->maxLength(65535),

                    Forms\Components\Select::make('type')
                        ->options(FeedbackQuestionsTypes::class)->required(),

                    ])->columnSpan(2)->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('question_en')->label('question en')
                    ->searchable()->sortable(),

                Tables\Columns\TextColumn::make('question_ar')->label('question ar')
                    ->searchable()->sortable(),

                TextColumn::make('type')
                    ->label('type')
                    ->formatStateUsing(fn ($state) => FeedbackQuestionsTypes::tryFrom($state)?->getLabel() ?? '-'),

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
            'index' => Pages\ListFeedback::route('/'),
            'create' => Pages\CreateFeedback::route('/create'),
            'edit' => Pages\EditFeedback::route('/{record}/edit'),
        ];
    }
}
