<?php

namespace App\Filament\Resources\FeedbackAnswerResource\Pages;

use App\Filament\Resources\FeedbackAnswerResource;
use Filament\Resources\Pages\ViewRecord;

class ViewFeedbackAnswer extends ViewRecord
{
    protected static string $resource = FeedbackAnswerResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['user'] = $this->record?->user?->fullName ?? '---';
        $data['experience'] = $this->record?->booking->experience?->title_en ?? '---';
        $data['question'] = $this->record?->question?->question_en ?? '---';

        return $data;
    }
}
