<?php

namespace App\Filament\Resources;

use App\Enum\AppTypes;
use App\Enum\ContactUsAppType;
use App\Enum\ContactUsStatus;
use App\Filament\Resources\ContactUsResource\Pages;
use App\Filament\Resources\ContactUsResource\RelationManagers;
use App\Mails\ReplyContactUsMail;
use App\Models\ContactUs;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;

class ContactUsResource extends Resource
{
    protected static ?string $model = ContactUs::class;

    protected static ?string $navigationIcon = 'heroicon-o-phone';
    protected static ?string $navigationLabel = 'Contact Us';
    protected static ?string $label = 'Contact U';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('first_name')
                    ->columnSpan(1)
                    ->label('Name'),
                Forms\Components\TextInput::make('subject')
                    ->columnSpan(1),
                Forms\Components\TextInput::make('body')
                    ->columnSpan(2),

                Forms\Components\TextInput::make('phone')
                    ->default('----')
                    ->columnSpan(1),

                Forms\Components\Select::make('status')
                    ->options(ContactUsStatus::class)->required(),

                Forms\Components\DatePicker::make('created_at')
                    ->format('Y-m-d')
                    ->label('sent date')
                    ->columnSpan(1),

                Forms\Components\DatePicker::make('reply_date')
                  ->format('Y-m-d')
                    ->columnSpan(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('first_name')
                    ->searchable()->label('Name')
                    ->sortable(),

                Tables\Columns\TextColumn::make('subject')
                    ->searchable()->sortable(),

                Tables\Columns\TextColumn::make('app_type')
                    ->formatStateUsing(fn (int $state): string => ContactUsAppType::from($state)->getLabel())
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('from_app')
                    ->formatStateUsing(fn (int $state): string => AppTypes::from($state)->getLabel())
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('phone')->default('---')
                    ->searchable()->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->formatStateUsing(fn ($state) => ContactUsStatus::tryFrom($state)?->getLabel() ?? '-'),

            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(fn () => collect(ContactUsStatus::cases())
                        ->mapWithKeys(fn (ContactUsStatus $status) => [
                            $status->value => $status->getLabel()
                        ])
                        ->toArray())
            ])
            ->actions([
                Tables\Actions\Action::make('reply')
                    ->modalHeading('Send a Reply')
                    ->modalButton('Send Reply')
                    ->label('Reply')
                    ->form([
                        Forms\Components\TextInput::make('subject')
                            ->label('Reply Subject')
                            ->required(),
                        Forms\Components\Textarea::make('message')
                            ->label('Reply Message')
                            ->required(),
                    ])
                    ->action(function (ContactUs $record, array $data) {
                        Mail::to($record->email)->send(new ReplyContactUsMail($data['subject'], $data['message']));
                        $record->status = ContactUsStatus::REPLIED->value;
                        $record->reply_date = now();
                        $record->save();
                        Notification::make()
                            ->title('sent successfully')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\ViewAction::make()->action(function (ContactUs $record) {
                    $record->update(['status' => ContactUsStatus::SEEN->value]);
                }),
                Tables\Actions\DeleteAction::make()
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListContactUs::route('/'),
            'edit' => Pages\EditContactUs::route('/{record}/edit'),
        ];
    }
}
