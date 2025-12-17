<?php

namespace App\Filament\Widgets;

use App\Enum\UserType;
use App\Models\User;
use Filament\Widgets\ChartWidget;

class GuestsChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected static ?string $heading = 'Guests Registration';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Guests Registration',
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
        $guests = User::query()
            ->selectRaw('count(*) as count, YEAR(created_at) as year, MONTH(created_at) as month')
            ->whereBetween('created_at', [now()->subMonths(5), now()])
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->where('type', UserType::USER->value)
            ->get();

        $data = [];
        foreach ($guests as $guest) {
            $data[] = $guest->count;
        }

        return $data;
    }

    public function getDescription(): ?string
    {
        return 'The number of guests registered per month.';
    }
}
