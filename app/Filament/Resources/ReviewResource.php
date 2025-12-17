<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Models\Rate;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ReviewResource extends Resource
{
    protected static ?string $model = Rate::class;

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
                Forms\Components\TextInput::make('rate')
                    ->label('Rate')
                    ->disabled(),
                Forms\Components\TextInput::make('activation')
                    ->label('Activation Status')
                    ->disabled(),

                Forms\Components\RichEditor::make('description')->columnSpan(2)->disabled(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('user.first_name')
                    ->formatStateUsing(fn ($record) => $record->user->first_name . ' ' . $record->user->last_name)
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHas('user', function ($query) use ($search) {
                            $query->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"]);
                        });
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('experience.title_en')
                    ->searchable()->sortable()->default('---'),

                Tables\Columns\TextColumn::make('rate')
                    ->searchable()->sortable(),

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
                Action::make('Activate')
                    ->action(function (Rate $record) {
                        $record->activation = true;
                        $record->save();
                    })
                    ->hidden(fn(Rate $record): bool => $record->activation),
                Action::make('Deactivate')
                    ->action(function (Rate $record) {
                        $record->activation = false;
                        $record->save();
                    })
                    ->visible(fn(Rate $record): bool => $record->activation),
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
            'index' => Pages\ListReviews::route('/'),
            'view' => Pages\ViewReview::route('/{record}'),
        ];
    }
}
