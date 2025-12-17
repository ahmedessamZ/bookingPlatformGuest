<?php

namespace App\Filament\Widgets;

use App\Enum\BookingStatusEnum;
use App\Models\Booking;
use Filament\Widgets\ChartWidget;

class BookingChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected static ?string $heading = 'Booking History';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Booking Created',
                    'data' => $this->getBookingsCountPerMonth(),
                    'borderWidth' => 2,
                ],
            ],
            'labels' => collect(range(5, 0))
                ->map(fn($monthsAgo) => now()->subMonths($monthsAgo)->format('M'))
                ->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    private function getBookingsCountPerMonth(): array
    {
        $bookings = Booking::query()->where("status", '!=', BookingStatusEnum::NEW->value)
            ->selectRaw('count(*) as count, YEAR(created_at) as year, MONTH(created_at) as month')
            ->whereBetween('created_at', [now()->subMonths(5), now()])
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $data = [];
        foreach ($bookings as $booking) {
            $data[] = $booking->count;
        }

        return $data;
    }

    public function getDescription(): ?string
    {
        return 'The number of bookings created per month.';
    }
}
