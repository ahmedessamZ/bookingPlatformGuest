<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FeedbackAnswerResource\Pages;
use App\Filament\Resources\FeedbackAnswerResource\RelationManagers;
use App\Models\FeedbackAnswer;
use App\Models\Rate;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FeedbackAnswerResource extends Resource
{
    protected static ?string $model = FeedbackAnswer::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Experiences';

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Forms\Components\TextInput::make('user')
                ->label('User')
                ->disabled(),
            Forms\Components\TextInput::make('experience')
                ->label('Experience Title')
                ->disabled(),
            Forms\Components\TextInput::make('question')
                ->label('Question')
                ->disabled(),
            Forms\Components\TextInput::make('answer')
                ->label('Answer')
                ->disabled(),
            Forms\Components\DateTimePicker::make('created_at')
                ->label('Created At')
                ->disabled(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.fullName')->sortable(),

                Tables\Columns\TextColumn::make('booking.experience.title_en')
                    ->searchable()->sortable()->default('---'),

                Tables\Columns\TextColumn::make('question.question_en')
                    ->searchable()->sortable()->default('---'),

                Tables\Columns\TextColumn::make('answer')
                    ->searchable()->sortable()->default('---'),

                Tables\Columns\TextColumn::make('created_at')
                    ->searchable()->sortable(),
            ])
            ->filters([

            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListFeedbackAnswers::route('/'),
            'view' => Pages\ViewFeedbackAnswer::route('/{record}'),
        ];
    }
}
