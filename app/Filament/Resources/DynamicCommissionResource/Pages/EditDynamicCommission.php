<?php

namespace App\Filament\Resources\DynamicCommissionResource\Pages;

use App\Filament\Resources\DynamicCommissionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Models\Experience;
use Filament\Notifications\Notification;

class EditDynamicCommission extends EditRecord
{
    protected static string $resource = DynamicCommissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }

    protected function afterSave(): void
    {
        $newCommissionRate = (float) $this->record->value;

        $updatedExperiences = Experience::whereNull('custom_commission_rate')
            ->get();

        $experienceCount = 0;
        $amenityCount = 0;

        foreach ($updatedExperiences as $experience) {
            if ($experience->is_day_use_enabled && $experience->price) {
                $originalPrice = $experience->price;
                $experience->price_after = getPriceAfter($newCommissionRate, $originalPrice);
                if ($experience->day_use_allow_special_price) {
                    $originalSpecialPrice = $experience->day_use_special_price;
                    $experience->day_use_special_price_after = getPriceAfter($newCommissionRate, $originalSpecialPrice);
                }
            }

            if ($experience->is_full_day_enabled && $experience->full_day_price) {
                $originalFullDayPrice = $experience->full_day_price;
                $experience->full_day_price_after = getPriceAfter($newCommissionRate, $originalFullDayPrice);
                if ($experience->full_day_allow_special_price) {
                    $originalFullDaySpecialPrice = $experience->full_day_special_price;
                    $experience->full_day_special_price_after = getPriceAfter($newCommissionRate, $originalFullDaySpecialPrice);
                }
            }

            $experience->save();
            $experienceCount++;

            $amenities = $experience->amenities;
            foreach ($amenities as $amenity) {
                if ($amenity->price) {
                    $originalAmenityPrice = $amenity->price;
                    $amenity->price_after = getPriceAfter($newCommissionRate, $originalAmenityPrice);
                    $amenity->save();
                    $amenityCount++;
                }
            }
        }

        Notification::make()
            ->title('Commission Rate Updated')
            ->body("Updated $experienceCount experiences and $amenityCount amenities with the new commission rate of {$newCommissionRate}%.")
            ->success()
            ->send();
    }
}
