<?php

namespace App\Filament\Resources;

use App\Enum\PromoCodeTypes;
use App\Filament\Resources\PromoCodeResource\Pages;
use App\Filament\Resources\PromoCodeResource\RelationManagers;
use App\Models\PromoCode;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PromoCodeResource extends Resource
{
    protected static ?string $model = PromoCode::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\TextInput::make('code')
                        ->required()->label('Promotion Code')
                        ->maxLength(255)->minLength(5),

                    Forms\Components\TextInput::make('discount')
                        ->required()->numeric()->label('Promotion Code')
                        ->maxValue(100)->minValue(1)->integer(),

                    Forms\Components\TextInput::make('description_en')
                        ->required()->columnSpan(2)
                        ->maxLength(65535),

                    Forms\Components\TextInput::make('description_ar')
                        ->required()->columnSpan(2)
                        ->maxLength(65535),

                    Forms\Components\DatePicker::make('start_date')
                        ->required()->minDate(now()->format("Y-m-d")),

                    Forms\Components\DatePicker::make('end_date')
                        ->required()->minDate(now()->format("Y-m-d"))  ->rule(function (Forms\Get $get) {
                            return 'after:' . $get('start_date');}),

                    Forms\Components\Select::make('type')
                        ->options(PromoCodeTypes::class)->required(),



                    Forms\Components\Select::make('activation')
                        ->boolean()
                        ->options([
                            '1' => 'Active',
                            '0' => 'Inactive',
                        ])
                        ->default('0')
                        ->required()
                        ->label('Status'),
                    ])->columnSpan(2)->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('type')
                    ->label('type')
                    ->formatStateUsing(fn ($state) => PromoCodeTypes::tryFrom($state)?->getLabel() ?? '-'),

                Tables\Columns\TextColumn::make('code')->label('promotion code')
                    ->searchable()->sortable(),

                Tables\Columns\TextColumn::make('discount')
                    ->searchable()->sortable(),

                Tables\Columns\TextColumn::make('end_date')
                    ->searchable()->sortable(),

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

                Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('start_date'),
                        Forms\Components\DatePicker::make('end_date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['start_date'],
                                fn (Builder $query, $date): Builder => $query->whereDate('start_date', '>=', $date),
                            )
                            ->when(
                                $data['end_date'],
                                fn (Builder $query, $date): Builder => $query->whereDate('end_date', '<=', $date),
                            );
                    })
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
            'index' => Pages\ListPromoCodes::route('/'),
            'create' => Pages\CreatePromoCode::route('/create'),
            'edit' => Pages\EditPromoCode::route('/{record}/edit'),
        ];
    }
}
