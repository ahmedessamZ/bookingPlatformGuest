<?php

namespace App\Filament\Resources;

use App\Enum\ActivationTypeEnum;
use App\Enum\DaysEnum;
use App\Enum\ExperienceType;
use App\Enum\Months;
use App\Filament\Exports\BookingExporter;
use App\Filament\Exports\ExperienceExporter;
use App\Filament\Resources\ExperienceResource\Pages;
use App\Models\Experience;
use App\Notifications\Experience\SendExperienceAcceptedNotifications;
use App\Notifications\Experience\SendExperienceRejectedNotifications;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Form;
use Filament\Infolists\Components\Actions;
use Filament\Infolists\Components\Actions\Action;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Spatie\MediaLibrary\Support\MediaStream;

class ExperienceResource extends Resource
{
    protected static ?string $model = Experience::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Experiences';

    protected static ?string $recordRouteKeyName = 'id';
    
    public static function form(Form $form): Form
    {
        return $form
            ->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('title_en')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('Type')->getStateUsing(fn($record) =>
                $record->is_day_use_enabled && $record->is_full_day_enabled ? 'Experience & Stay' : ($record->is_full_day_enabled ? 'Stay' : ($record->is_day_use_enabled ? 'Experience' : 'Unknown'))),

                TextColumn::make('Status')->getStateUsing(fn($record) => ActivationTypeEnum::tryFrom($record->status)->getLabel()),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(fn() => collect(ActivationTypeEnum::cases())
                        ->mapWithKeys(fn(ActivationTypeEnum $status) => [
                            $status->value => $status->getLabel()
                        ])
                        ->toArray()),
                Tables\Filters\SelectFilter::make('city_id')
                    ->label('City')
                    ->relationship('city', 'name_en')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'title_en'),
                Tables\Filters\SelectFilter::make('type')
                    ->label(label: 'Type')
                    ->multiple()
                    ->options([
                        ExperienceType::EXPERIENCE->value => 'Experience',
                        ExperienceType::STAY->value => 'Stay',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                in_array(ExperienceType::EXPERIENCE->value, $data['values']),
                                fn(Builder $query, $date): Builder => $query->where('is_day_use_enabled', true),
                            )
                            ->when(
                                in_array(ExperienceType::STAY->value, $data['values']),
                                fn(Builder $query, $date): Builder => $query->where('is_full_day_enabled', true),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([]),
            ])->headerActions([
                ExportAction::make()
                    ->exporter(ExperienceExporter::class)->formats([
                        ExportFormat::Xlsx,
                        ExportFormat::Csv,
                    ])
            ])
            ->defaultPaginationPageOption(25);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Experience')
                    ->schema([
                        TextEntry::make('title_en'),
                        TextEntry::make('title_ar'),
                        TextEntry::make('user.first_name')->label('Owner')
                            ->url(fn($record) => $record->user?->id ? url('/admin/hosts/' . $record->user?->id . '/edit') : '#'),
                        TextEntry::make('type')
                            ->label('Type')
                            ->getStateUsing(fn($record) =>
                            $record->is_day_use_enabled && $record->is_full_day_enabled ? 'Experience & Stay' : ($record->is_full_day_enabled ? 'Stay' : ($record->is_day_use_enabled ? 'Experience' : 'Unknown'))),

                        TextEntry::make('description_en')->columnSpan(2)->html()->hidden(fn($record) => !$record->is_day_use_enabled),
                        TextEntry::make('description_ar')->columnSpan(2)->html()->hidden(fn($record) => !$record->is_day_use_enabled),

                        TextEntry::make('food_menu_en')->columnSpan(2)->html()->default('---'),
                        TextEntry::make('food_menu_ar')->columnSpan(2)->html()->default('---'),

                        TextEntry::make('category')->label('Experience Type'),
                        TextEntry::make('category.title_en')->label('Category'),
                        TextEntry::make('guest_space_title')->label('Door Type'),
                        TextEntry::make('city.name_en')->label('City')->default('Not Found'),

                        TextEntry::make('status')->label('status')
                            ->getStateUsing(fn($record) => ActivationTypeEnum::tryFrom($record->status)->getLabel()),

                        TextEntry::make('min_guests')->hidden(fn($record) => !$record->is_day_use_enabled),
                        TextEntry::make('max_guests')->hidden(fn($record) => !$record->is_day_use_enabled),

                        TextEntry::make('price')->money('SAR')->hidden(fn($record) => !$record->is_day_use_enabled),
                        TextEntry::make('price_after')->label('price after service fee')->money('SAR')->hidden(fn($record) => !$record->is_day_use_enabled),
                        TextEntry::make('custom_commission_rate')
                            ->label('Custom Commission Rate')
                            ->formatStateUsing(fn ($state) => ($state === null || $state == '0') ? 'Default' : $state . '%')
                            ->color(fn ($state) => ($state === null || $state == '0') ? 'gray' : 'success'),
                        TextEntry::make('spacial_requests')->label('Special Requests in English')->default('---'),
                        TextEntry::make('spacial_requests_ar')->label('Special Requests in Arabic')->default('---'),

                        TextEntry::make('all_days')->label('Days')->getStateUsing(function ($record) {
                            if ($record->all_days) {
                                return 'All Days';
                            } elseif(!$record->which_days == null) {
                                $days = explode(',', $record->which_days);
                                $data = '';
                                foreach ($days as $day) {
                                    $data .= DaysEnum::from($day)->getLabel() . ', ';
                                }
                                $data = rtrim($data, ', ');
                                return $data;
                            }else{
                                return 'No Days';
                            }
                        }),
                        TextEntry::make('all_months')->label('Months')->getStateUsing(function ($record) {
                            if ($record->all_months) {
                                return 'All Months';
                            } elseif(!$record->which_months == null) {
                                $months = explode(',', $record->which_months);
                                $data = '';
                                foreach ($months as $month) {
                                    $data .= Months::from($month)->getLabel() . ', ';
                                }
                                $data = rtrim($data, ', ');
                                return $data;
                            }else{
                                return 'No Months';
                            }
                        }),

                        TextEntry::make('specificDates')->label('specific Dates')->getStateUsing(function ($record) {
                            if ($record->specificDates) {
                                return $record->specificDates->pluck('specific_date')->toArray();
                            }else{
                                return 'No Specific Dates selected';
                            }
                        }),

                        TextEntry::make('created_at')->dateTime(),
                    ])->columnSpan(2)->columns(2),

                Section::make('Stay')
                    ->schema([
                        TextEntry::make('description_stay_en')->html()->columnSpan(2)->label('description en'),
                        TextEntry::make('description_stay_ar')->html()->columnSpan(2)->label('description ar'),

                        TextEntry::make('full_day_min_guests')->label('min guests'),
                        TextEntry::make('full_day_max_guests')->label('max guests'),

                        TextEntry::make('full_day_price')->label('price')->money('SAR'),
                        TextEntry::make('full_day_price_after')->label('price after service fee')->money('SAR'),

                    ])->columnSpan(2)->columns(2)->hidden(fn($record) => !$record->is_full_day_enabled),

                Section::make('Amenities')
                    ->schema([
                        RepeatableEntry::make('amenities')->label('')
                            ->schema([
                                TextEntry::make('name_en'),
                                TextEntry::make('name_ar'),
                                TextEntry::make('available_quantity'),
                                TextEntry::make('price'),
                                TextEntry::make('price_after'),
                            ])
                            ->columns(2)
                    ])->hidden(fn($record) => $record->name_en),

                Section::make('Time Slots')
                    ->schema([
                        RepeatableEntry::make('times')->label('')
                            ->schema([
                                TextEntry::make('type')->getStateUsing(fn($record) => ExperienceType::tryFrom($record->type)?->getLabel()),
                                TextEntry::make('check_in')->time(),
                                TextEntry::make('check_out')->time(),
                            ])
                            ->columns(3)
                    ]),


                Section::make('gallery')
                    ->schema([
                        TextEntry::make('images')
                            ->label('Images')
                            ->html()
                            ->getStateUsing(function ($record) {
                                $allowedImageTypes = [
                                    'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/jpg'
                                ];
                                $images = $record->getMedia('experiences_galleries')->filter(function ($media) use ($allowedImageTypes) {
                                    return in_array($media->mime_type, $allowedImageTypes);
                                });
                                if ($images->isEmpty()) {
                                    return null;
                                }
                                $html = '';
                                foreach ($images as $image) {
                                    $url = $image->getFullUrl();
                                    $html .= '<a href="' . $url . '" target="_blank" rel="noopener"><img src="' . $url . '" style="max-width:300px;margin:10px 10px 10px 0;display:inline-block;border-radius:8px;box-shadow:0 2px 8px #ccc;" /></a>';
                                }
                                return $html;
                            }),
                        TextEntry::make('videos')
                            ->label('Videos')
                            ->html()
                            ->getStateUsing(function ($record) {
                                $videos = $record->getMedia('experiences_galleries')->filter(function ($media) {
                                    return str_starts_with($media->mime_type, 'video');
                                });
                                if ($videos->isEmpty()) {
                                    return null;
                                }
                                $html = '';
                                foreach ($videos as $video) {
                                    $html .= '<video controls width="300" style="margin:10px 0;display:block;"><source src="' . $video->getFullUrl() . '" type="' . $video->mime_type . '">Your browser does not support the video tag.</video>';
                                }
                                return $html;
                            }),
                    ]),

                Actions::make([

                    Action::make('is_featured')
                        ->visible(fn($record) => !$record->is_featured)
                        ->action(
                            function (array $data, Experience $record): void {
                                $record->is_featured = 1;
                                $record->save();
                            }
                        )->label('mark as featured'),


                    Action::make('downloadAllAttachments')
                        ->label('Download Images')
                        ->color('info')
                        ->action(function (Experience $record) {
                            // Same logic as above:
                            $allMedia = new Collection();

                            // Parent media
                            $allMedia = $allMedia->merge($record->getMedia('experiences_galleries'));

                            return MediaStream::create($record->title_en . '.zip')
                                ->addMedia($allMedia);
                        }),

                    Action::make('is_featured')
                        ->visible(fn($record) => $record->is_featured)
                        ->action(
                            function (array $data, Experience $record): void {
                                $record->is_featured = 0;
                                $record->save();
                            }
                        )->label(' unfeatured'),


                    Action::make('approve')->form([
                        Checkbox::make('verify')->label('sent verification email')
                    ])->color('success')->modalSubmitActionLabel('Approve')
                        ->action(function (array $data, Experience $record): void {
                            $record->status = ActivationTypeEnum::ACTIVE->value;
                            $record->save();
                            if ($data['verify']) {
                                try {
                                    // $record->user->notify(new SendExperienceAcceptedNotifications($record->fresh()));
                                } catch (\Exception $e) {
                                    Log::error('Error sending notification: ' . $e->getMessage(), ['exception' => $e]);
                                }
                            }
                            Notification::make()
                                ->title('approved successfully')
                                ->success()->send();
                        })
                        ->hidden(fn($record) =>  $record->status == ActivationTypeEnum::ACTIVE->value),

                    Action::make('reject')->form([
                        Forms\Components\TextInput::make('rejection_reason')->label('rejection reason')->maxLength(255),
                    ])->color('danger')->modalSubmitActionLabel('Reject')
                        ->action(function (array $data, Experience $record): void {
                            $record->status = ActivationTypeEnum::REJECT->value;
                            $record->rejection_reason = $data['rejection_reason'] ?? null;
                            $record->save();
                            try {
                                // $record->user->notify(new SendExperienceRejectedNotifications($record->fresh()));
                            } catch (\Exception $e) {
                                Log::error('Error sending notification: ' . $e->getMessage(), ['exception' => $e]);
                            }
                            Notification::make()
                                ->title('Rejected successfully')
                                ->success()->send();
                        })->hidden(fn($record) =>  $record->status == ActivationTypeEnum::REJECT->value),

                        Action::make('setCustomCommission')
                        ->label('Set Custom Commission')
                        ->form(function (Experience $record) {
                            return [
                                Forms\Components\TextInput::make('commission_rate')
                                    ->label('Custom Commission Rate')
                                    ->default($record->custom_commission_rate) // Display existing value
                                    ->numeric()
                                    ->suffix('%')
                                    ->minValue(0)
                                    ->maxValue(100),
                                
                                Forms\Components\Section::make('Current Prices')
                                    ->schema([
                                        Forms\Components\Placeholder::make('current_price')
                                            ->label('Current Original Price')
                                            ->content(fn () => $record->is_day_use_enabled ? 
                                                number_format($record->price, 2) .' '.config('app.default_currency', 'SAR'): 'N/A'),
                                            
                                        Forms\Components\Placeholder::make('current_price_after')
                                            ->label('Current Price After Commission')
                                            ->content(fn () => $record->is_day_use_enabled ? 
                                                number_format($record->price_after, 2) .' '.config('app.default_currency', 'SAR'): 'N/A'),
                                            
                                        Forms\Components\Placeholder::make('current_full_day_price')
                                            ->label('Current Stay Original Price')
                                            ->content(fn () => $record->is_full_day_enabled ? 
                                                number_format($record->full_day_price, 2) .' '.config('app.default_currency', 'SAR'): 'N/A')
                                            ->visible(fn () => $record->is_full_day_enabled),
                                            
                                        Forms\Components\Placeholder::make('current_full_day_price_after')
                                            ->label('Current Stay Price After Commission')
                                            ->content(fn () => $record->is_full_day_enabled ? 
                                                number_format($record->full_day_price_after, 2) .' '.config('app.default_currency', 'SAR'): 'N/A')
                                            ->visible(fn () => $record->is_full_day_enabled),
                                    ])
                                    ->columns(2)
                            ];
                        })
                        ->action(function (array $data, Experience $record): void {
                            $record->custom_commission_rate = $data['commission_rate'];
                            $commissionRate = (float) $data['commission_rate'];
                            
                            if ($record->is_day_use_enabled) {
                                $originalPrice = $record->price;
                                $record->price_after = getPriceAfter($commissionRate, $originalPrice);
                                if($record->day_use_allow_special_price) {
                                    $originalSpecialPrice = $record->day_use_special_price;
                                    $record->day_use_special_price_after = getPriceAfter($commissionRate, $originalSpecialPrice);
                                }
                            }
                            
                            if ($record->is_full_day_enabled) {
                                $originalFullDayPrice = $record->full_day_price;
                                $record->full_day_price_after = getPriceAfter($commissionRate, $originalFullDayPrice);
                                if($record->full_day_allow_special_price ) {
                                    $originalFullDaySpecialPrice = $record->full_day_special_price;
                                    $record->full_day_special_price_after = getPriceAfter($commissionRate, $originalFullDaySpecialPrice);
                                }
                            }
                            
                            $record->save();

                            if($record->amenities &&  $record->amenities->count() > 0) {
                                $amenityCount = 0;
                                foreach ($record->amenities as $amenity) {
                                    if ($amenity->price) {
                                        $originalAmenityPrice = $amenity->price;
                                        $amenity->price_after = getPriceAfter($commissionRate, $originalAmenityPrice);
                                        $amenity->save();
                                        $amenityCount++;
                                    }
                                }

                                Notification::make()
                                    ->title('Custom commission rate applied')
                                    ->body("Commission rate of {$commissionRate}% has been applied to the prices and and {$amenityCount} amenities")
                                    ->success()
                                    ->send();
                            }else{
                                Notification::make()
                                    ->title('Custom commission rate applied')
                                    ->body("Commission rate of {$commissionRate}% has been applied to the prices")
                                    ->success()
                                    ->send();
                            }

                        })

                ]),

            ]);
    }



    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExperiences::route('/'),
            'view' => Pages\ViewExperience::route('/{record}'),
        ];
    }
}
