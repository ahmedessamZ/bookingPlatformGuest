<?php

namespace App\Filament\Resources;

use App\Enum\GenderType;
use App\Enum\HostLanguage;
use App\Enum\UserType;
use App\Filament\Exports\BookingExporter;
use App\Filament\Exports\UserExporter;
use App\Filament\Resources\HostResource\Actions\LoginAsHostAction;
use App\Filament\Resources\HostResource\Pages;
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

class HostResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Users';

    protected static ?int $navigationSort = 2;

    public static function getLabel(): string
    {
        return 'Hosts';
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Host Information')->schema([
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
                    Forms\Components\Select::make('c_code')
                        ->label('Country Code')
                        ->options(getCountryCodes())
                        ->searchable()
                        ->required(),
                    Forms\Components\TextInput::make('phone')
                        ->label('Phone')
                        ->prefix(fn(?User $record) => $record ? $record->c_code : null)
                        ->required()
                        ->maxLength(15)
                        ->unique(ignoreRecord: true),
                    Forms\Components\Select::make('city_id')
                        ->label('City')
                        ->relationship('city', 'name_en')
                        ->required(),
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
                    Forms\Components\Repeater::make('hostLanguage')
                        ->relationship('hostLanguage')
                        ->schema([
                            Forms\Components\Hidden::make('user_id')->default(fn(?User $record) => $record?->id),
                            Forms\Components\Hidden::make('language_name_en')->default('English'),
                            Forms\Components\Hidden::make('language_name_ar')->default('اللغه الأنجليزيه'),
                            Forms\Components\Select::make('proficiency_level')
                                ->label('Proficiency Level')
                                ->options([
                                    HostLanguage::NON_SPEAKER->value => 'Non Speaker',
                                    HostLanguage::LOW->value => 'Low',
                                    HostLanguage::MEDIUM->value => 'Medium',
                                    HostLanguage::PROFICIENT->value => 'Proficient',
                                ])
                                ->required(),
                        ])
                        ->defaultItems(0)
                        ->maxItems(1)
                        ->columnSpan('full'),
                    Forms\Components\Toggle::make('enable_notifications')
                        ->label('Notifications')
                        ->default(true),
                    Forms\Components\Hidden::make('type')
                        ->default(UserType::HOST->value)
                        ->dehydrated(),
                    Forms\Components\Hidden::make('preferred_language')
                        ->default('arabic')
                        ->dehydrated(),

                    Forms\Components\Fieldset::make('Bank Information')
                        ->relationship('bankInformation')
                        ->schema([
                            Forms\Components\TextInput::make('holder_name')
                                ->label('Holder Name')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('bank_name')
                                ->label('Bank Name')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('account_number')
                                ->label('Account Number')
                                ->maxLength(50),
                            Forms\Components\TextInput::make('iban')
                                ->label('IBAN')
                                ->maxLength(50),
                        ])->columns(2),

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
                return $query->where('type', UserType::HOST->value);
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
                Tables\Columns\TextColumn::make('city.name_en')
                    ->label('City'),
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
                Tables\Filters\SelectFilter::make('city_id')
                    ->label('City')
                    ->relationship('city', 'name_en'),
                Tables\Filters\SelectFilter::make('gender')
                    ->label('Gender')
                    ->options([
                        GenderType::MALE->value => 'Male',
                        GenderType::FEMALE->value => 'Female',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                LoginAsHostAction::make(),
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
            'index' => Pages\ListHosts::route('/'),
            'create' => Pages\CreateHost::route('/create'),
            'edit' => Pages\EditHost::route('/{record}/edit'),
        ];
    }

    public function getFileDisk(): string
    {
        return 's3';
    }
}
