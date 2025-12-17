<?php

namespace App\Filament\Resources;

use App\Enum\GenderType;
use App\Enum\UserType;
use App\Filament\Exports\BookingExporter;
use App\Filament\Exports\UserExporter;
use App\Filament\Resources\GuestResource\Pages;
use App\Models\User;
use Exception;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\GuestResource\Actions\LoginAsGuestAction;

class GuestResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Users';

    protected static ?int $navigationSort = 2;

    public static function getLabel(): string
    {
        return 'Guest';
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Guest Information')->schema([
                    Forms\Components\SpatieMediaLibraryFileUpload::make('image')
                        ->collection('profile-picture')
                        ->label('Profile Picture')
                        ->columnSpan('full')
                        ->disk('s3')
                        ->visible('public'),
                    Forms\Components\TextInput::make('first_name')
                        ->label('First Name')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('last_name')
                        ->label('Last Name')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->required()
                        ->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('password')
                        ->password()
                        ->label('Password')
                        ->maxLength(255)
                        ->minLength(6)
                        ->required(fn($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord)
                        ->revealable()
                        ->autocomplete(false)
                        ->dehydrated(fn($state) => filled($state)),
                    Forms\Components\TextInput::make('c_code')
                        ->label('Country Code')
                        ->maxLength(5)
                        ->numeric()
                        ->required(),
                    Forms\Components\TextInput::make('phone')
                        ->label('Phone')
                        ->prefix(fn(?User $record) => $record ? $record->c_code : null)
                        ->maxLength(15)
                        ->required()
                        ->unique(ignoreRecord: true),
                    Forms\Components\Select::make('type')
                        ->label('User Type')
                        ->options([
                            UserType::USER->value => 'Guest',
                            UserType::COMPANY->value => 'Company',
                        ])
                        ->required(),
                    Forms\Components\Select::make('country_id')
                        ->label('Country')
                        ->relationship('country', 'name_en')
                        ->required(),
                    Forms\Components\Select::make('preferred_language')
                        ->label('Preferred Language')
                        ->options([
                            'English' => 'English',
                            'Arabic' => 'Arabic',
                        ]),
                    Forms\Components\Select::make('activation')
                        ->options([
                            \App\Enum\UserActivation::ACTIVE->value => \App\Enum\UserActivation::ACTIVE->getLabel(),
                            \App\Enum\UserActivation::SUSPEND->value => \App\Enum\UserActivation::SUSPEND->getLabel(),
                            \App\Enum\UserActivation::PENDING->value => \App\Enum\UserActivation::PENDING->getLabel(),
                            \App\Enum\UserActivation::COMPLETE_PROFILE->value => \App\Enum\UserActivation::COMPLETE_PROFILE->getLabel(),
                            \App\Enum\UserActivation::WAITING_APPROVAL->value => \App\Enum\UserActivation::WAITING_APPROVAL->getLabel(),
                        ])
                        ->default('0')
                        ->required()
                        ->label('Account Status')
                        ->columnSpan(1),
                    Forms\Components\Textarea::make('about_you')
                        ->label('About You')
                        ->maxLength(1000),
                    Forms\Components\Textarea::make('about_you_ar')
                        ->label('About You (Arabic)')
                        ->maxLength(1000),
                    Forms\Components\Toggle::make('enable_notifications')
                        ->label('Enable Notifications')
                        ->default(true),
                ])->columns(2)->columnSpan(2),
            ]);
    }

    /**
     * @throws Exception
     */
    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                return  $query->whereIn('type', [UserType::USER->value, UserType::COMPANY->value]);
            })
            ->columns([
                Tables\Columns\SpatieMediaLibraryImageColumn::make('image')
                    ->collection('profile-picture')
                    ->label('Image'),
                Tables\Columns\TextColumn::make('first_name')
                    ->label('First Name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('last_name')
                    ->label('Last Name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('c_code')
                    ->label('code'),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->getStateUsing(function ($record) {
                        return UserType::tryFrom($record->type)?->name ?? 'Unknown';
                    }),
                Tables\Columns\TextColumn::make('country.name_en')
                    ->label('Country'),
                Tables\Columns\TextColumn::make('activation')
                    ->label('Account Status')
                    ->badge()
                    ->color(fn ($record) => match (\App\Enum\UserActivation::tryFrom($record->activation)) {
                        \App\Enum\UserActivation::ACTIVE => 'success',
                        \App\Enum\UserActivation::SUSPEND => 'danger',
                        \App\Enum\UserActivation::PENDING => 'warning',
                        \App\Enum\UserActivation::COMPLETE_PROFILE => 'info',
                        \App\Enum\UserActivation::WAITING_APPROVAL => 'gray',
                        default => 'gray',
                    })
                    ->getStateUsing(function ($record) {
                        $activation = \App\Enum\UserActivation::tryFrom($record->activation);
                        return $activation ? $activation->getLabel() : 'Unknown';
                    }),
                Tables\Columns\BooleanColumn::make('enable_notifications')
                    ->label('Notifications'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Host Type')
                    ->options([
                        UserType::USER->value => 'Guest',
                        UserType::COMPANY->value => 'Company',
                    ]),
                Tables\Filters\SelectFilter::make('gender')
                    ->label('Gender')
                    ->options([
                        GenderType::MALE->value => 'Male',
                        GenderType::FEMALE->value => 'Female',
                    ]),
                Tables\Filters\SelectFilter::make('country_id')
                    ->label('Country')
                    ->relationship('country', 'name_en')
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                LoginAsGuestAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                ]),
            ])
            ->headerActions([
                ExportAction::make()
                    ->exporter(UserExporter::class)->formats([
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGuests::route('/'),
            'create' => Pages\CreateGuest::route('/create'),
            'edit' => Pages\EditGuest::route('/{record}/edit'),
        ];
    }

    public function getFileDisk(): string
    {
        return 's3';
    }
}
