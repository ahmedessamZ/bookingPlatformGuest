<?php

namespace App\Filament\Resources\BookingResource\Pages;

use App\DTOs\User\Booking\StoreBookingtDto;
use App\Enum\BookingStatus;
use App\Enum\BookingStatusEnum;
use App\Enum\BookingType;
use App\Enum\DaysEnum;
use App\Enum\Months;
use App\Enum\UserType;
use App\Filament\Resources\BookingResource;
use App\Models\Amenity;
use App\Models\Booking;
use App\Models\BookingAmenity;
use App\Models\BookingDate;
use App\Models\Experience;
use App\Models\User;
use App\Services\Booking\StoreBookingService;
use App\DTOs\User\Booking\StoreBookingDto; // You'll need to create this DTO
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Database\Eloquent\Model;

class CreateBookings extends CreateRecord
{
    protected static string $resource = BookingResource::class;

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)
                    ->schema([
                        Select::make('host_id')
                            ->label('Select Host')
                            ->placeholder('Choose a host first')
                            ->options(function () {
                                return User::where('type', UserType::HOST->value)
                                    ->active()
                                    ->whereHas('experiences')
                                    ->get()
                                    ->mapWithKeys(function ($host) {
                                        $name = trim($host->first_name . ' ' . $host->last_name) ?: $host->email;
                                        return [$host->id => $name];
                                    });
                            })
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function (Set $set) {
                                $set('experience_id', null);
                                $set('booking_date', null);
                                $set('amenities', []);
                                $set('selected_time_slot', null);
                            })
                            ->required(),

                        Select::make('user_id')
                            ->label('Select Guest')
                            ->placeholder('Choose a guest')
                            ->options(function () {
                                return User::whereIn('type', [UserType::USER->value, UserType::COMPANY->value])->active()
                                    ->get()
                                    ->mapWithKeys(function ($user) {
                                        $name = trim($user->first_name . ' ' . $user->last_name) ?: $user->email;
                                        $type = $user->type === UserType::COMPANY->value ? ' (Company)' : ' (Guest)';
                                        return [$user->id => $name . $type];
                                    });
                            })
                            ->searchable()
                            ->required(),
                    ]),

                Select::make('experience_id')
                    ->label('Select Experience')
                    ->placeholder('Select host first')
                    ->options(function (Get $get) {
                        $hostId = $get('host_id');
                        if (!$hostId) {
                            return [];
                        }

                        return Experience::where('user_id', $hostId)
                            ->active()
                            ->get()
                            ->mapWithKeys(function ($experience) {
                                return [$experience->id => $experience->title_en];
                            });
                    })
                    ->live()
                    ->afterStateUpdated(function (Set $set) {
                        $set('booking_date', null);
                        $set('amenities', []);
                        
                        $set('booking_type', BookingType::DAY_USE->value);
                    })
                    ->required()
                    ->disabled(fn (Get $get) => !$get('host_id')),

                Select::make('booking_type')
                    ->label('Booking Type')
                    ->options(function (Get $get) {
                        $experienceId = $get('experience_id');
                        return $this->getExperienceBookingTypes($experienceId);
                    })
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $set('booked_date', null);
                        $set('check_out_date', null);
                    }),

                
                Grid::make(2)
                    ->schema([
                        DatePicker::make('check_in_date')
                            ->label('Check-in Date')
                            ->required()
                            ->visible(fn (Get $get): bool => $get('booking_type') === BookingType::FULL_DAY->value)
                            ->minDate(now()->addDay())
                            ->displayFormat('Y-m-d')
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, Get $get) {
                                // Auto-set check-out date to next day if not already set
                                if ($state && !$get('check_out_date')) {
                                    $checkInDate = Carbon::parse($state);
                                    $set('check_out_date', $checkInDate->addDay()->format('Y-m-d'));
                                }
                            })
                            ->extraAttributes(['class' => 'date-range-start']),

                        DatePicker::make('check_out_date')
                            ->label('Check-out Date')
                            ->required()
                            ->visible(fn (Get $get): bool => $get('booking_type') === BookingType::FULL_DAY->value)
                            ->minDate(function (Get $get) {
                                $checkInDate = $get('check_in_date');
                                return $checkInDate ? Carbon::parse($checkInDate)->addDay() : now()->addDays(2);
                            })
                            ->displayFormat('Y-m-d')
                            ->reactive()
                            ->extraAttributes(['class' => 'date-range-end']),
                    ])
                    ->visible(fn (Get $get): bool => $get('booking_type') === BookingType::FULL_DAY->value)
                    ->columnSpan('full'),

                DatePicker::make('booking_date')
                    ->label('Booking Date')
                    ->required()
                    ->visible(fn (Get $get): bool => $get('booking_type') === BookingType::DAY_USE->value)
                    ->minDate(now())
                    ->live()
                    ->afterStateUpdated(function (Set $set) {
                        $set('selected_time_slot', null);
                    }),

                Select::make('selected_time_slot')
                    ->label('Available Times')
                    ->visible(fn (Get $get): bool => $get('booking_type') === BookingType::DAY_USE->value)
                    ->placeholder('Select a time slot')
                    ->options(function (Get $get) {
                        $experienceId = $get('experience_id');
                        $bookingDate = $get('booking_date');
                        
                        if (!$experienceId || !$bookingDate) {
                            return [];
                        }

                        return $this->getAvailableTimeSlots($experienceId, $bookingDate);
                    })
                    ->required()
                    ->disabled(fn (Get $get) => !$get('experience_id') || !$get('booking_date'))
                    ->live(),

                Grid::make(3)
                    ->schema([
                        TextInput::make('many_gentlemen')
                            ->label('Number of Males')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->required(),
                        
                        TextInput::make('many_ladies')
                            ->label('Number of Females')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->required(),
                        
                        TextInput::make('many_children')
                            ->label('Number of Children')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->required(),
                    ]),

                Textarea::make('notes')
                    ->label('Notes for Host')
                    ->rows(3)
                    ->maxLength(1000),

                Repeater::make('amenities')
                    ->label('Extra Services/Amenities')
                    ->schema([
                        Select::make('amenity_id')
                            ->label('Service/Amenity')
                            ->options(function (Get $get) {
                                $experienceId = $get('../../experience_id');
                                
                                if (!$experienceId) {
                                    return [];
                                }

                                return Amenity::where('experience_id', $experienceId)
                                    ->get()
                                    ->mapWithKeys(function ($amenity) {
                                        $priceDisplay = $amenity->price_after ?? $amenity->price;
                                        $availableQty = $amenity->available_quantity ?? 0;
                                        
                                        return [$amenity->id => $amenity->name_en . ' (SAR ' . $priceDisplay . ') - Available: ' . $availableQty];
                                    });
                            })
                            ->distinct(),

                        TextInput::make('booked_quantity')
                            ->label('Quantity')
                            ->numeric()
                            ->default(1)
                            ->minValue(0)
                            ->required(),
                    ])
                    ->addActionLabel('Add Service/Amenity')
                    ->columns(2)
                    ->collapsed()
                    ->visible(function (Get $get) {
                        $experienceId = $get('experience_id');
                        if (!$experienceId) {
                            return false;
                        }

                        return Amenity::where('experience_id', $experienceId)->exists();
                    }),
            ]);
    }

    /**
     * Get available booking types based on experience capabilities
     */
    private function getExperienceBookingTypes($experienceId): array
    {
        if (!$experienceId) {
            return [];
        }

        $experience = Experience::find($experienceId);
        if (!$experience) {
            return [];
        }

        $options = [];

        // Check day use capability
        if ($experience->is_day_use_enabled) {
            $options[BookingType::DAY_USE->value] = 'Experience (Day Use)';
        }
        
        // Check full day capability
        if ($experience->is_full_day_enabled) {
            $options[BookingType::FULL_DAY->value] = 'Stay (Full Day)';
        }

        return $options;
    }

    /**
     * Get available time slots for an experience on a specific date
     */
    private function getAvailableTimeSlots(string $experienceId, string $bookingDate): array
    {
        try {
            $timeSlots = DB::table('experience_times')
                ->where('experience_id', $experienceId)
                ->orderBy('check_in')
                ->get();
            
            if ($timeSlots->isEmpty()) {    
                return [];
            }

            $options = [];
            foreach ($timeSlots as $slot) {
                $checkIn = Carbon::parse($slot->check_in)->format('h:i A');
                $checkOut = Carbon::parse($slot->check_out)->format('h:i A');
                
                $options["{$checkIn} - {$checkOut}"] = "{$checkIn} - {$checkOut}";
            }
            
            return $options;

        } catch (Exception $e) {
            Log::error('Error getting time slots: ' . $e->getMessage());
            return [];
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * Override the create method to use StoreBookingService
     */
    protected function handleRecordCreation(array $data): Model
    {
        try {
            $this->validateAmenityQuantities($data);

            $dto = $this->createBookingDto($data);
            
            $experience = Experience::find($data['experience_id']);
            
            if (!$experience) {
                throw new Exception('Experience not found');
            }

            $storeBookingService = resolve(StoreBookingService::class);
            
            $result = $storeBookingService
                ->setDto($dto)
                ->setExperience($experience)
                ->execute();

            $booking = $result->getBooking();

            Notification::make()
                ->success()
                ->title('Booking Created Successfully')
                ->body("Booking reference: {$booking->booking_ref}")
                ->send();

            return $booking;

        } catch (\InvalidArgumentException $e) {
            Notification::make()
                ->danger()
                ->title('Validation Error')
                ->body($e->getMessage())
                ->send();
            
            throw $e;
            
        } catch (\App\Exceptions\PromoCodeException $e) {
            Notification::make()
                ->danger()
                ->title('Promo Code Error')
                ->body($e->getMessage())
                ->send();
            
            throw $e;
            
        } catch (Exception $e) {
            Log::error('Admin booking creation error: ' . $e->getMessage(), [
                'data' => $data,
                'exception' => $e
            ]);

            Notification::make()
                ->danger()
                ->title('Booking Creation Failed')
                ->body('An unexpected error occurred. Please try again.')
                ->send();

            throw $e;
        }
    }

    /**
    * Validate amenity quantities before creating booking
    */
    private function validateAmenityQuantities(array $data): void
    {
        if (empty($data['amenities'])) {
            return;
        }

        $errors = [];
        
        foreach ($data['amenities'] as $index => $amenityData) {
            $amenityId = $amenityData['amenity_id'];
            $requestedQuantity = $amenityData['booked_quantity'];
            
            $amenity = Amenity::find($amenityId);
            
            if (!$amenity) {
                $errors[] = "Selected amenity no longer exists.";
                continue;
            }
            
            $availableQuantity = $amenity->available_quantity ?? 0;
            
            if ($requestedQuantity > $availableQuantity) {
                $amenityName = $amenity->name_en;
                $errors[] = "'{$amenityName}' - Requested quantity ({$requestedQuantity}) exceeds available quantity ({$availableQuantity}).";
            }
            
            if ($requestedQuantity <= 0) {
                $amenityName = $amenity->name_en;
                $errors[] = "'{$amenityName}' - Quantity must be greater than 0.";
            }
        }
        
        if (!empty($errors)) {
            throw new \InvalidArgumentException("Amenity validation failed:\n" . implode("\n", $errors));
        }
    }

    /**
     * Create DTO from form data
     */
    private function createBookingDto(array $data): StoreBookingtDto
    {
        $extraServices = [];
        if (!empty($data['amenities'])) {
            foreach ($data['amenities'] as $amenity) {
                $extraServices[] = [
                    'id' => $amenity['amenity_id'],
                    'quantity' => $amenity['booked_quantity']
                ];
            }
        }

        $guests = [
            'females' => $data['many_ladies'] ?? 0,
            'males' => $data['many_gentlemen'] ?? 0,
            'children' => $data['many_children'] ?? 0,
        ];

        $dates = [];
        if ($data['booking_type'] === 'full_day') {
            $checkIn = Carbon::parse($data['check_in_date']);
            $checkOut = Carbon::parse($data['check_out_date']);
            
            $currentDate = $checkIn->copy();
            while ($currentDate->lessThan($checkOut)) {
                $dates[] = $currentDate->format('Y-m-d');
                $currentDate->addDay();
            }
        } else {
            $dates = [$data['booking_date']];
        }
        
        $experienceType = $data['booking_type'] === BookingType::FULL_DAY->value ? 2 : 1;

        return new StoreBookingtDto([
            'experience_id' => $data['experience_id'],
            'dates' => $dates,
            'type' => $experienceType,
            'guests' => $guests,
            'extra_services' => $extraServices,
            'notes_for_host' => $data['notes'] ?? null,
            'selected_time_slot' => $data['selected_time_slot'] ?? null,
            'device_id' => 'admin-panel',
            'created_by_admin' => true,
            'user_id' => $data['user_id'],
        ]);
    }
}
