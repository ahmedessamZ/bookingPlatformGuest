<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdminResource\Pages;
use App\Models\Admin;
use App\Models\Role;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

class AdminResource extends Resource
{
    protected static ?string $model = Admin::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Admin Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Admin Information')->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(50)
                        ->columnSpan(1)
                        ->label('Full Name'),

                    Forms\Components\TextInput::make('email')
                        ->required()
                        ->email()
                        ->maxLength(255)
                        ->columnSpan(1)
                        ->label('Email Address')
                        ->unique(ignoreRecord: true),

                    Forms\Components\TextInput::make('password')
                        ->password()
                        ->label('Password')
                        ->maxLength(255)
                        ->minLength(6)
                        ->required(fn($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord)
                        ->revealable()
                        ->autocomplete(false)
                        ->afterStateHydrated(function (Forms\Components\TextInput $component, $state) {
                            $component->state('');
                        })
                        ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                        ->dehydrated(fn($state) => filled($state)),

                    Forms\Components\Select::make('activation')
                        ->boolean()
                        ->options([
                            '1' => 'Active',
                            '0' => 'Inactive',
                        ])
                        ->default('0')
                        ->required()
                        ->label('Account Status')
                        ->columnSpan(1),

                    Forms\Components\Select::make('role_id')
                        ->relationship('role', 'name')
                        ->options(fn() => Role::pluck('name', 'id')->toArray())
                        ->required()
                        ->label('Role')
                        ->columnSpan(2),

                    Forms\Components\SpatieMediaLibraryFileUpload::make('image')
                        ->collection('admin-avatar')
                        ->label('Profile Picture')
                        ->columnSpanFull(),
                ])->columns(2)->columnSpan(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\SpatieMediaLibraryImageColumn::make('image')
                    ->collection('admin-avatar')
                    ->label('Image'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('role.name')
                    ->label('Role')
                    ->sortable(),

                Tables\Columns\BooleanColumn::make('activation')
                    ->label('Active'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('activation')
                    ->label('Account Status')
                    ->options([
                        '1' => 'Active',
                        '0' => 'Inactive',
                    ]),
                Tables\Filters\SelectFilter::make('role_id')
                    ->label('Role')
                    ->relationship('role', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListAdmins::route('/'),
            'create' => Pages\CreateAdmin::route('/create'),
            'edit' => Pages\EditAdmin::route('/{record}/edit'),
        ];
    }
}
