<?php

namespace App\Filament\Exports;

use App\Models\Experience;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class ExperienceExporter extends Exporter
{
    protected static ?string $model = Experience::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('category'),
            ExportColumn::make('guest_space_title'),
            ExportColumn::make('title_ar'),
            ExportColumn::make('title_en'),
            ExportColumn::make('is_day_use_enabled'),
            ExportColumn::make('min_guests'),
            ExportColumn::make('max_guests'),
            ExportColumn::make('price'),
            ExportColumn::make('price_after'),
            ExportColumn::make('times.check_in')->label('Check In'),
            ExportColumn::make('times.check_out')->label('Check Out'),
            ExportColumn::make('full_address'),
            ExportColumn::make('is_full_day_enabled'),
            ExportColumn::make('full_day_min_guests'),
            ExportColumn::make('full_day_max_guests'),
            ExportColumn::make('full_day_price'),
            ExportColumn::make('full_day_price_after'),

        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your experiences export has completed and ' . number_format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }

    public function getFileDisk(): string
    {
        return 's3';
    }
}
