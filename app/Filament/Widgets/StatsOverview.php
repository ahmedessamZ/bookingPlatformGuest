<?php

namespace App\Filament\Widgets;

use App\Enum\BookingStatusEnum;
use App\Enum\UserType;
use App\Models\Booking;
use App\Models\Experience;
use App\Models\Favourite;
use App\Models\User;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

class StatsOverview extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $startDate = $this->filters['startDate'] ?? null;
        $endDate = $this->filters['endDate'] ?? null;

        return [
            Stat::make(
                'Number of Hosts',
                User::query()
                    ->where('type', UserType::HOST)
                    ->when($startDate, fn(Builder $query) => $query->whereDate('created_at', '>=', $startDate))
                    ->when($endDate, fn(Builder $query) => $query->whereDate('created_at', '<=', $endDate))
                    ->count()
            )
                ->description(' ')->color('primary')
                ->descriptionIcon('heroicon-s-user-group', IconPosition::After)
                ->url('/admin/hosts'),

            Stat::make(
                'Number of Guests',
                User::query()->whereIn('type', [UserType::USER->value, UserType::COMPANY->value])
                    ->when($startDate, fn(Builder $query) => $query->whereDate('created_at', '>=', $startDate))
                    ->when($endDate, fn(Builder $query) => $query->whereDate('created_at', '<=', $endDate))
                    ->count()
            )
                ->description(' ')->color('primary')
                ->descriptionIcon('heroicon-m-users', IconPosition::After)
                ->url('/admin/guests'),

            Stat::make(
                'Number of Booking',
                Booking::query()->where("status", '!=', BookingStatusEnum::NEW->value)
                    ->when($startDate, fn(Builder $query) => $query->whereDate('created_at', '>=', $startDate))
                    ->when($endDate, fn(Builder $query) => $query->whereDate('created_at', '<=', $endDate))
                    ->count()
            )
                ->description(' ')->color('primary')
                ->descriptionIcon('heroicon-s-calendar', IconPosition::Before)
                ->url('/admin/bookings'),

            Stat::make(
                'Number of Experiences',
                Experience::query()
                    ->when($startDate, fn(Builder $query) => $query->whereDate('created_at', '>=', $startDate))
                    ->when($endDate, fn(Builder $query) => $query->whereDate('created_at', '<=', $endDate))
                    ->count()
            )
                ->description(' ')->color('primary')
                ->descriptionIcon('heroicon-m-rectangle-group', IconPosition::After)
                ->url('/admin/experiences'),

            Stat::make(
                'Favorites',
                Favourite::query()
                    ->whereHas('experience', function ($query) {
                        $query->whereNull('deleted_at');
                    })
                    ->when($startDate, fn(Builder $query) => $query->whereDate('created_at', '>=', $startDate))
                    ->when($endDate, fn(Builder $query) => $query->whereDate('created_at', '<=', $endDate))
                    ->count()
            )
                ->description(' ')->color('primary')
                ->descriptionIcon('heroicon-m-heart', IconPosition::After)
                ->url('/admin/favourite-experiences'),

        ];
    }
}
