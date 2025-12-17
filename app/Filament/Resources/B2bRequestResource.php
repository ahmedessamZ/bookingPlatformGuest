<?php

namespace App\Filament\Resources;

use App\Filament\Resources\B2bRequestResource\Pages;
use App\Filament\Resources\B2bRequestResource\RelationManagers;
use App\Models\B2bRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;

class B2bRequestResource extends Resource
{
    protected static ?string $model = B2bRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationLabel = 'B2B Requests';

    protected static ?string $modelLabel = 'B2B Request';

    protected static ?string $pluralModelLabel = 'B2B Requests';

    protected static ?string $navigationGroup = 'Business';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Request Information')
                    ->schema([
                        Forms\Components\TextInput::make('request_type')
                            ->label('Request Type')
                            ->disabled()
                            ->dehydrated(),

                        Forms\Components\TextInput::make('request_slug')
                            ->label('Experience Slug')
                            ->disabled()
                            ->dehydrated()
                            ->helperText('The slug of the experience this request is for'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Customer Information')
                    ->description('Original customer submission - read only to maintain integrity')
                    ->schema([
                        Forms\Components\TextInput::make('full_name')
                            ->label('Full Name')
                            ->disabled()
                            ->dehydrated(),

                        Forms\Components\TextInput::make('email')
                            ->label('Email Address')
                            ->disabled()
                            ->dehydrated(),

                        Forms\Components\TextInput::make('number')
                            ->label('Phone Number')
                            ->disabled()
                            ->dehydrated(),

                        Forms\Components\TextInput::make('date')
                            ->label('Preferred Date')
                            ->disabled()
                            ->dehydrated()
                            ->formatStateUsing(fn ($state) => $state ? (is_string($state) ? $state : $state->format('Y-m-d H:i')) : null),

                        Forms\Components\Textarea::make('requirements')
                            ->label('Special Requirements')
                            ->disabled()
                            ->dehydrated()
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('created_at')
                            ->label('Submitted At')
                            ->disabled()
                            ->dehydrated()
                            ->formatStateUsing(fn ($state) => $state ? (is_string($state) ? $state : $state->format('M j, Y \a\t g:i A')) : null)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('request_type')
                    ->label('Type')
                    ->colors([
                        'primary' => 'Venues',
                        'success' => 'Experiences',
                        'warning' => 'Customized Trips',
                    ])
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('request_slug')
                    ->label('Experience')
                    ->formatStateUsing(function ($state, $record) {
                        if (empty($state)) return 'N/A';

                        $experience = \DB::table('b2b_experiences')
                            ->where('slug', $state)
                            ->first();

                        return $experience?->title_en ?? $state;
                    })
                    ->limit(30)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 30) {
                            return null;
                        }
                        return $state;
                    })
                    ->searchable(),

                Tables\Columns\TextColumn::make('full_name')
                    ->label('Customer Name')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->copyable()
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('number')
                    ->label('Phone')
                    ->copyable()
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('date')
                    ->label('Preferred Date')
                    ->dateTime('M j, Y \a\t g:i A')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('requirements')
                    ->label('Requirements')
                    ->limit(40)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 40) {
                            return null;
                        }
                        return $state;
                    })
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Submitted At')
                    ->dateTime('M j, Y \a\t g:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('request_type')
                    ->label('Request Type')
                    ->options([
                        'Venues' => 'Venues',
                        'Experiences' => 'Experiences',
                        'Customized Trips' => 'Customized Trips',
                    ]),

                Filter::make('has_requirements')
                    ->label('Has Requirements')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('requirements')->where('requirements', '!=', '')),

                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from')
                            ->label('Submitted From'),
                        DatePicker::make('created_until')
                            ->label('Submitted Until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListB2bRequests::route('/'),
            'create' => Pages\CreateB2bRequest::route('/create'),
        ];
    }
}
