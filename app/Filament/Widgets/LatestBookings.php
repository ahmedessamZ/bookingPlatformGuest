<?php

namespace App\Filament\Widgets;

use App\Enum\BookingStatusEnum;
use App\Models\Booking;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestBookings extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Today\'s Bookings';

    protected static ?int $sort = 3;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Booking::query()->where("status" , '!=' , BookingStatusEnum::NEW->value)->whereDate("created_at", now()->toDateString())->latest()
            )
            ->columns([
                Tables\Columns\TextColumn::make('booking_ref')
                    ->label('Booking Ref')
                    ->searchable(),

                TextColumn::make('User Name')
                    ->getStateUsing(fn($record) => $record->user->FullName) // Assuming FullName is a computed property or concatenated value
                    ->searchable(query: function ($query, $search) {
                        $query->whereHas('user', function ($query) use ($search) {
                            $query->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"]);
                        });
                    }),

                Tables\Columns\TextColumn::make('Booking Date')->getStateUsing(
                    fn($record) =>
                    $record->booking_type == 'day_use' ? $record->getFirstDate() : $record->getFullDayDates()
                ),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        BookingStatusEnum::CANCEL->value => 'danger',
                        BookingStatusEnum::PAID->value => 'success',
                        BookingStatusEnum::COMPLETED->value => 'success',
                        BookingStatusEnum::REJECTED->value => 'danger',
                        BookingStatusEnum::NEW->value => 'gray',
                        BookingStatusEnum::ACCEPTED->value => 'success',
                        BookingStatusEnum::PENDING->value => 'warning',
                    })
                    ->icons([
                        'heroicon-o-rectangle-stack',
                        'heroicon-o-x-circle' => BookingStatusEnum::CANCEL->value,
                        'heroicon-s-currency-dollar' => BookingStatusEnum::PAID->value,
                        'heroicon-s-check-circle' => BookingStatusEnum::COMPLETED->value,
                        'heroicon-o-x-mark' => BookingStatusEnum::REJECTED->value,
                        'heroicon-s-calendar' => BookingStatusEnum::NEW->value,
                        'heroicon-s-check' => BookingStatusEnum::ACCEPTED->value,
                        'heroicon-o-rectangle-stack' => BookingStatusEnum::PENDING->value,
                    ]),

                TextColumn::make('Booking type')->getStateUsing(
                    fn($record) =>
                    $record->booking_type == "day_use" ? 'Experience' : "stay"
                ),

                TextColumn::make('Reservation')->getStateUsing(
                    fn($record) =>
                    $record->switch_special_booking == 1 ? "Special" : "Normal"
                ),
            ])->actions([
                Tables\Actions\ViewAction::make(),
            ]);
    }
}
