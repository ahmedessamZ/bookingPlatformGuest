<?php

namespace App\Filament\Resources\ReviewResource\Pages;

use App\Filament\Resources\ReviewResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewReview extends ViewRecord
{
    protected static string $resource = ReviewResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['user'] = $this->record?->user?->fullName ?? '---';
        $data['experience'] = $this->record?->experience?->title_en ?? '---';
        $data['activation'] = $this->record?->activation ? 'Active' : 'Inactive';


        return $data;
    }
}
