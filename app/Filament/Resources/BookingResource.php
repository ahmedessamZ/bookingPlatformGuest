<?php

namespace App\Filament\Resources;

use App\Enum\BookingStatusEnum;
use App\Enum\BookingType;
use App\Enum\UserType;
use App\Events\AfterApproveBooking;
use App\Events\AfterPayBooking;
use App\Filament\Exports\BookingExporter;
use App\Filament\Resources\BookingResource\Pages;
use App\Filament\Resources\BookingResource\Widgets\BookingOverview;
use App\Http\Controllers\PayfortController;
use App\Models\Amenity;
use App\Models\Booking;
use Exception;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Form;
use Filament\Infolists\Components\Actions;
use Filament\Infolists\Components\Actions\Action;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\DTOs\Host\Booking\RejectBookingDto;
use App\Services\Booking\RejectBookingService;
use App\Services\Booking\HostCancelBookingService;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Experiences';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('user_id')
                    ->label('Guest')
                    ->relationship('user', 'email')
                    ->required(),
                    
                Select::make('experience_id')
                    ->label('Experience')
                    ->relationship('experience', 'title_en')
                    ->required(),
                    
                TextInput::make('booking_ref')
                    ->label('Booking Reference')
                    ->default(fn() => 'BK' . now()->format('YmdHis') . rand(100, 999)),
            ]);
    }

    /**
     * @throws Exception
     */
    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                return $query->where(function ($query) {
                    $query->where('status', '!=', BookingStatusEnum::NEW->value)
                          ->orWhere('created_by_admin', 1);
                });
            })
            ->columns([
                Tables\Columns\TextColumn::make('booking_ref')
                    ->label('Booking Ref')
                    ->searchable(),

                TextColumn::make('User Name')
                    ->getStateUsing(fn($record) =>
                        $record->user
                            ? (
                                trim($record->user->first_name . ' ' . $record->user->last_name)
                                ?: (
                                    ($record->user->c_code && $record->user->phone)
                                        ? ($record->user->c_code . $record->user->phone)
                                        : $record->user->email
                                )
                            )
                            : ''
                    )
                    ->searchable(query: function ($query, $search) {
                        $query->whereHas('user', function ($query) use ($search) {
                            $query->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
                                  ->orWhereRaw("CONCAT(c_code, phone) LIKE ?", ["%{$search}%"])
                                  ->orWhere('email', 'like', "%{$search}%");
                        });
                    }),

                TextColumn::make('Booking type')->getStateUsing(
                    fn($record) =>
                    $record->booking_type == "day_use" ? 'Experience' : "stay"
                ),

                Tables\Columns\TextColumn::make('Booking Date')->getStateUsing(
                    fn($record) =>
                    $record->booking_type == 'day_use' ? $record->getFirstDate() : $record->getFullDayDates()
                ),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        BookingStatusEnum::NEW->value => 'gray',
                        BookingStatusEnum::CANCEL->value => 'danger',
                        BookingStatusEnum::PAID->value => 'success',
                        BookingStatusEnum::COMPLETED->value => 'success',
                        BookingStatusEnum::REJECTED->value => 'danger',
                        BookingStatusEnum::ACCEPTED->value => 'success',
                        BookingStatusEnum::PENDING->value => 'warning',
                    })
                    ->icons([
                        'heroicon-o-rectangle-stack',
                        'heroicon-o-clock' => BookingStatusEnum::NEW->value,
                        'heroicon-o-x-circle' => BookingStatusEnum::CANCEL->value,
                        'heroicon-s-currency-dollar' => BookingStatusEnum::PAID->value,
                        'heroicon-s-check-circle' => BookingStatusEnum::COMPLETED->value,
                        'heroicon-o-x-mark' => BookingStatusEnum::REJECTED->value,
                        'heroicon-s-check' => BookingStatusEnum::ACCEPTED->value,
                        'heroicon-o-rectangle-stack' => BookingStatusEnum::PENDING->value,
                    ]),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->date(),

                TextColumn::make('Payfort ID')->getStateUsing(function ($record) {
                    return $record->order?->fort_id ? Str::limit($record->order->fort_id, 10, '...') : '--';
                })->label('Payfort ID')->toggleable(1),

                TextColumn::make('Reservation')->getStateUsing(
                    fn($record) =>
                    $record->switch_special_booking == 1 ? "Special" : "Normal"
                ),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(fn() => collect(BookingStatusEnum::cases())
                        ->filter(fn(BookingStatusEnum $status) => $status !== BookingStatusEnum::NEW)
                        ->mapWithKeys(fn(BookingStatusEnum $status) => [
                            $status->value => $status->getLabel()
                        ])
                        ->toArray()),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from')
                            ->placeholder(fn($state): string => 'Dec 18, ' . now()->subYear()->format('Y')),
                        DatePicker::make('created_until')
                            ->placeholder(fn($state): string => now()->format('M d, Y')),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'] ?? null,
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'] ?? null,
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['created_from'] ?? null) {
                            $indicators['created_from'] = 'Order from ' . Carbon::parse($data['created_from'])->toFormattedDateString();
                        }
                        if ($data['created_until'] ?? null) {
                            $indicators['created_until'] = 'Order until ' . Carbon::parse($data['created_until'])->toFormattedDateString();
                        }

                        return $indicators;
                    }),
                Tables\Filters\SelectFilter::make('type')
                    ->label(label: 'Guest Type')
                    ->options([
                        UserType::USER->value => 'Guest',
                        UserType::COMPANY->value => 'Company',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['value'] == UserType::USER->value,
                                fn(Builder $query, $date): Builder => $query->whereHas('user', fn(Builder $query) => $query->where('type', UserType::USER->value)),
                            )
                            ->when(
                                $data['value'] == UserType::COMPANY->value,
                                fn(Builder $query, $date): Builder => $query->whereHas('user', fn(Builder $query) => $query->where('type', UserType::COMPANY->value)),
                            );
                    }),
                Tables\Filters\SelectFilter::make('booking_type')
                    ->label('Booking Type')
                    ->options([
                        BookingType::DAY_USE->value => 'Experience',
                        BookingType::FULL_DAY->value => 'Stay',
                    ]),
                Tables\Filters\SelectFilter::make('switch_special_booking')
                    ->label('Special booking')
                    ->options([
                        1 => 'special',
                        0 => 'normal',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('paymentLink')
                    ->label(fn(Booking $record) => $record->payment_link ? 'View Link' : 'Generate Link')
                    ->icon(fn(Booking $record) => $record->payment_link ? 'heroicon-o-eye' : 'heroicon-o-link')
                    ->color(fn(Booking $record) => $record->payment_link ? 'success' : 'primary')
                    ->modalHeading(fn() => 'Payment Link')
                    ->modalIcon('heroicon-o-link')
                    ->modalDescription(fn(Booking $record) => "Payment link for booking reference: {$record->booking_ref}")
                    ->modalContent(function (Booking $record) {
                        if (!$record->payment_link) {
                            try {
                                $record = $record->fresh();
                                $record->load(['user', 'experience', 'order', 'amenities']);
                                
                                $payfortController = app(PayfortController::class);
                                $paymentPage = $payfortController->getPaymentLink($record);
                                
                                $record->update([
                                    'payment_link' => $paymentPage
                                ]);
                                
                                Notification::make()
                                    ->success()
                                    ->title('Payment Link Generated')
                                    ->body('Payment link has been generated successfully!')
                                    ->send();
                            } catch (Exception $e) {
                                Log::error('Payment link generation error: ' . $e->getMessage(), [
                                    'booking_id' => $record->id,
                                    'exception' => $e
                                ]);
                                
                                Notification::make()
                                    ->danger()
                                    ->title('Error')
                                    ->body('Failed to generate payment link: ' . $e->getMessage())
                                    ->send();
                                
                                return 'Failed to generate payment link.';
                            }
                        }
                        
                        return view('filament.components.payment-link-modal', [
                            'paymentLink' => $record->fresh()->payment_link
                        ]);
                    })
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false)
                    ->visible(function(Booking $record) {
                        return (
                            $record->status === BookingStatusEnum::NEW->value && 
                            $record->created_by_admin == 1
                        );
                    })
                    ->tooltip(fn(Booking $record) => $record->payment_link ? 'View payment link' : 'Generate payment link'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                ]),
            ])->headerActions([
                Tables\Actions\CreateAction::make(),
                ExportAction::make()
                    ->exporter(BookingExporter::class)->formats([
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
                Section::make('Booking Details')
                    ->schema([
                        TextEntry::make('experience.title_en')
                            ->label('Experience')
                            ->url(fn($record) => url('/admin/experiences/' . $record->experience->id)),

                        TextEntry::make('user.fullName')
                            ->label('Booking User')
                            ->getStateUsing(fn($record) =>
                                $record->user
                                    ? (
                                        trim($record->user->first_name . ' ' . $record->user->last_name)
                                        ?: (
                                            ($record->user->c_code && $record->user->phone)
                                                ? ($record->user->c_code . $record->user->phone)
                                                : $record->user->email
                                        )
                                    )
                                    : ''
                            )
                            ->url(fn($record) => url('/admin/guests/' . $record->user->id . '/edit')),

                        TextEntry::make('booking_type')
                            ->label('Booking Type')
                            ->getStateUsing(fn($record) => $record->booking_type == 'day_use' ? 'Experience' : 'Stay'),

                        TextEntry::make('switch_special_booking')
                            ->label('Reservation Category')
                            ->getStateUsing(fn($record) => $record->switch_special_booking == 0 ? 'Normal Booking Request' : 'Special Booking Request'),

                        TextEntry::make('booking_ref')
                            ->label('Booking Ref'),

                        TextEntry::make('experience.user.fullName')
                            ->label('Host Name')
                            ->url(fn($record) => url('/admin/hosts/' . $record->experience->user->id . '/edit')),

                        TextEntry::make('many_ladies')->label('Number of Females'),
                        TextEntry::make('many_gentlemen')->label('Number of Males'),
                        TextEntry::make('many_children')->label('Number of Children'),

                        TextEntry::make('notes')->label('Notes for Host'),

                        TextEntry::make('amenities')
                            ->label('Extra Experience/Services')
                            ->getStateUsing(function ($record) {
                                return $record->amenities->map(function ($amenity) {
                                    $amenityDetails = Amenity::find($amenity->amenity_id);
                                    return 'Service name: ' . $amenityDetails->name_en . ' / Price: ' . $amenityDetails->price . ' / Price After: ' . $amenityDetails->price_after . ' /Booked quantity: ' . $amenity->booked_quantity;
                                })->join('<br>');
                            })->html(),

                        TextEntry::make('experience.price_after')
                            ->label('Experience Price')
                            ->getStateUsing(fn($record) => $record->booking_type == 'day_use' ? $record->experience->price_after : $record->experience->full_day_price_after)
                            ->money('SAR'),

                        TextEntry::make('total_price')->label('Total After Discount')->money('SAR'),
                        TextEntry::make('mc_gross')->label('Total Amount')->money('SAR'),

                        TextEntry::make('getFirstDate')
                            ->label('Booked Date')
                            ->getStateUsing(fn($record) => $record->booking_type == 'day_use' ? $record->getFirstDate() : $record->getFullDayDates()),

                        TextEntry::make('booked_time_slot')
                            ->label('Booked Time Slot')
                            ->visible(fn($record) => $record->booking_type === 'day_use')
                            ->getStateUsing(fn($record) => $record->booked_time_slot ?? 'No time slot selected'),

                        TextEntry::make('special_booking_start_time')
                            ->label('Special Booking Arrival Time')
                            ->getStateUsing(function ($record) {
                                return $record->special_booking_start_time;
                            })->hidden(fn($record) => $record->special_booking_start_time === null),
                            

                        TextEntry::make('status')->label('Booking Status'),

                        TextEntry::make('cancelled_by')
                            ->label('Cancelled By')
                            ->hidden(fn($record) => $record->cancelled_by === null),

                        TextEntry::make('created_at')->label('Created Time')->dateTime(),
                    ])->columnSpan(2)->columns(2),

                Section::make('Payment Info')
                    ->schema([
                        TextEntry::make('order.booking_ref')->label('Booking Ref'),
                        TextEntry::make('order.transaction_id')->label('Transaction ID'),
                        TextEntry::make('order.fort_id')->label('Payfort ID'),
                        TextEntry::make('order.amount')->label('Total Amount')->money('SAR'),
                        TextEntry::make('order.created_at')->label('Created Time')->dateTime(),
                    ])->hidden(fn($record) => $record->status !== 'paid' && !isset($record->order))->columnSpan(2)->columns(2),

                Actions::make([
                    Action::make('accept')
                        ->visible(fn($record) => (
                            $record->status == BookingStatusEnum::PENDING->value || 
                            (
                                in_array($record->user->type, [UserType::USER->value, UserType::HOST->value]) && 
                                $record->status == BookingStatusEnum::PAID->value
                            )
                            ))                
                        ->action(function (array $data, Booking $record): void {
                            $record->status = 'accepted';
                            $record->save();
                            try {
                                AfterApproveBooking::dispatch($record);
                            } catch (Exception $e) {
                                Log::error('Error sending notification: ' . $e->getMessage(), ['exception' => $e]);
                            }
                        })->label('Accept'),

                    Action::make('reject')
                        ->visible(fn($record) => (
                            $record->status == BookingStatusEnum::PENDING->value || 
                            (
                                in_array($record->user->type, [UserType::USER->value, UserType::HOST->value]) && 
                                $record->status == BookingStatusEnum::PAID->value
                            )
                        ))
                        ->action(function (array $data, Booking $record): void {
                            $data = [ 'booking_id' => $record->id , 'note' => 'Booking has been rejected by the admin' , 'is_admin_reject' => true];
                            $dto = new RejectBookingDto($data);
                            $service = resolve(RejectBookingService::class);
                            $service->execute($dto);
                        })->label('Reject')
                        ->requiresConfirmation(),

                        Action::make('Cancel')
                        ->visible(fn($record) => (
                            $record->status == BookingStatusEnum::ACCEPTED->value || 
                            (
                                $record->user->type ==UserType::COMPANY->value && 
                                $record->status == BookingStatusEnum::PAID->value
                            )
                        ))
                        ->action(function (array $data, Booking $record): void {
                            $data = [ 'booking_id' => $record->id , 'note' => 'Booking has been cancelled by the admin' , 'is_admin_reject' => true];
                            $dto = new RejectBookingDto($data);
                            $service = resolve(HostCancelBookingService::class);
                            $service->execute($dto);
                        })->label('Cancel')
                        ->requiresConfirmation(),

                    Action::make('mark_as_paid')
                        ->visible(fn($record) => $record->user->type == UserType::COMPANY->value && $record->status == 'accepted')
                        ->action(function (array $data, Booking $record): void {
                            $record->status = 'paid';
                            $record->save();
                            try {
                                AfterPayBooking::dispatch($record);
                            } catch (Exception $e) {
                                Log::error('Error sending notification: ' . $e->getMessage(), ['exception' => $e]);
                            }
                        })->label('Mark Company Booking as Paid'),
                ]),

                Section::make('Review')
                    ->hidden(fn($record) => $record->feedBack->isEmpty())
                    ->schema([
                        RepeatableEntry::make('feedBack')->label("")->schema([
                            TextEntry::make('question.question_en')->label(''),
                            TextEntry::make('answer')->label(''),
                        ])->columns(2)->columnSpan(2)
                    ])->collapsible(),
            ]);
    }

    public static function getWidgets(): array
    {
        return [
            BookingOverview::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBookings::route('/create'),
            'view' => Pages\ViewBooking::route('/{record}'),
        ];
    }
}
