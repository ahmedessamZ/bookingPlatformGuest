<?php

namespace App\Filament\Resources\NotificationResource\Pages;

use App\Enum\UserActivation;
use App\Enum\UserType;
use App\Filament\Resources\NotificationResource;
use App\Models\User;
use App\Notifications\FirebaseNotification;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Resources\Pages\Page;

class PushNotification extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string $resource = NotificationResource::class;
    protected static string $view = 'push-notification';
    public $user_type;
    public $title_en;
    public $body_en;
    public $title_ar;
    public $body_ar;

    public function mount(): void
    {
        $this->form->fill();
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\Select::make('user_type')
                ->label('User Type')
                ->options([
                    'All' => 'All',
                    UserType::USER->value => 'Guest',
                    UserType::COMPANY->value => 'Company',
                    UserType::HOST->value => 'Host',
                ])
                ->required(),

            Forms\Components\Grid::make(2)
                ->schema([
                    Forms\Components\TextInput::make('title_en')
                        ->label('Title En')
                        ->required()
                        ->maxLength(60)
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('title_ar')
                        ->label('Title Ar')
                        ->required()
                        ->maxLength(60)
                        ->columnSpan(1),
                ]),

            Forms\Components\Grid::make(2)
                ->schema([
                    Forms\Components\Textarea::make('body_en')
                        ->label('Body En')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan(1),

                    Forms\Components\Textarea::make('body_ar')
                        ->label('Body Ar')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan(1),
                ]),
        ];
    }

    public function sendNotification()
    {
        $data = $this->form->getState();

        dispatch(function () use ($data) {
            if ($data['user_type'] == UserType::USER->value) {
                $users = User::query()
                    ->whereIn('type', [UserType::USER->value])
                    ->where('activation', UserActivation::ACTIVE->value)
                    ->where('enable_notifications', true)
                    ->get();
            } elseif($data['user_type'] == UserType::HOST->value) {
                $users = User::query()
                    ->where('type', UserType::HOST->value)
                    ->where('activation', UserActivation::ACTIVE->value)
                    ->where('enable_notifications', true)
                    ->get();
            } elseif ($data['user_type'] == UserType::COMPANY->value){
                $users = User::query()
                    ->where('type', UserType::COMPANY->value)
                    ->where('activation', UserActivation::ACTIVE->value)
                    ->where('enable_notifications', true)
                    ->get();
            }else{
                $users = User::query()
                    ->where('activation', UserActivation::ACTIVE->value)
                    ->where('enable_notifications', true)
                    ->get();
            }

            foreach ($users as $user) {
                $user->notifyNow(new FirebaseNotification($data));
            }
        });

        FilamentNotification::make()
            ->title('Success')
            ->body('Notification sent successfully!')
            ->success()
            ->send();
    }
}
