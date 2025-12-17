<?php

namespace App\Filament\Resources\BookingResource\Widgets;

use App\Filament\Resources\BookingResource\Pages\ListBookings;
use Filament\Widgets\Concerns\InteractsWithPageTable;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BookingOverview extends BaseWidget
{
    use InteractsWithPageTable;

    protected function getTablePage(): string
    {
        return ListBookings::class;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Total orders', $this->getPageTableQuery()->count()),
            Stat::make('Pending Orders', $this->getPageTableQuery()->where('status', 'pending')->count()),
            Stat::make('Completed Orders', $this->getPageTableQuery()->where('status', 'completed')->count()),
        ];
    }
}
