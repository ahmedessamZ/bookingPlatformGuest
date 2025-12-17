<?php

namespace App\Filament\Resources\FeedbackAnswerResource\Pages;

use App\Filament\Resources\FeedbackAnswerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFeedbackAnswers extends ListRecords
{
    protected static string $resource = FeedbackAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
//            Actions\CreateAction::make(),
        ];
    }
}
