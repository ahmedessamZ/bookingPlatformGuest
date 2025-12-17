<?php

namespace App\Filament\Exports;

use App\Models\Seo;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class SeoExporter extends Exporter
{
    protected static ?string $model = Seo::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('type'),
            ExportColumn::make('meta_title'),
            ExportColumn::make('meta_title_ar'),
            ExportColumn::make('meta_desc'),
            ExportColumn::make('meta_desc_ar'),
            ExportColumn::make('meta_key'),
            ExportColumn::make('created_at'),
            ExportColumn::make('updated_at'),
            ExportColumn::make('html_code'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your seo export has completed and ' . number_format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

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
