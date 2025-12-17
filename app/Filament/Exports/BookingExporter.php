<?php

namespace App\Filament\Exports;

use App\Models\Booking;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class BookingExporter extends Exporter
{
    protected static ?string $model = Booking::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('booking_ref'),
            ExportColumn::make('many_gentlemen'),
            ExportColumn::make('many_ladies'),
            ExportColumn::make('many_children'),
            ExportColumn::make('total_price'),
            ExportColumn::make('is_rated'),
            ExportColumn::make('status'),
            ExportColumn::make('rejection_reason'),
            ExportColumn::make('created_at'),
            ExportColumn::make('discount'),
            ExportColumn::make('code'),
            ExportColumn::make('notes'),
            ExportColumn::make('booking_type'),
            ExportColumn::make('switch_special_booking'),
            ExportColumn::make('special_booking_start_time'),
            ExportColumn::make('reminder_sent'),
            ExportColumn::make('cancelled_by'),
            ExportColumn::make('auto_cancellation_reminder_sent'),
            ExportColumn::make('deleted_at'),

        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your Bookings export has completed and ' . number_format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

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
