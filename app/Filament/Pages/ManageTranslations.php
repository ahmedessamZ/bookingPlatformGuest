<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\File;
use Filament\Notifications\Notification;

class ManageTranslations extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    // This property holds the translations that will be shown in the form.
    public $translations = [];

    // Optional: set a navigation icon for the sidebar
    protected static ?string $navigationIcon = 'heroicon-o-language';

    protected static string $view = 'filament.pages.manage-translations';

    public function mount(): void
    {
        // Define the paths for the JSON files
        $enPath = base_path('lang/en.json');
        $arPath = base_path('lang/ar.json');

        // Load the JSON files if they exist; otherwise use empty arrays.
        $enData = File::exists($enPath) ? json_decode(File::get($enPath), true) : [];
        $arData = File::exists($arPath) ? json_decode(File::get($arPath), true) : [];

        // Get the union of all keys from both files.
        $keys = array_unique(array_merge(array_keys($enData), array_keys($arData)));
        $this->translations = [];
        foreach ($keys as $key) {
            $this->translations[] = [
                'key' => $key,
                'en'  => $enData[$key] ?? '',
                'ar'  => $arData[$key] ?? '',
            ];
        }

        // Pre-fill the form state.
        $this->form->fill([
            'translations' => $this->translations,
        ]);
    }

    /**
     * Define the form schema.
     */
    protected function getFormSchema(): array
    {
        return [
            Repeater::make('translations')
                ->schema([
                    TextInput::make('key')
                        ->label('Translation Key')
                        ->required()
                        ->readOnly() // makes it non-editable but still submits its value
                        ->columnSpanFull(),
                    TextInput::make('en')
                        ->label('English')
                        ->required(),
                    TextInput::make('ar')
                        ->label('Arabic')
                        ->required(),
                ])
                ->columns(3)
                ->minItems(1),
        ];
    }

    /**
     * This method is called when the form is submitted.
     */
    public function saveTranslations()
    {
        // Retrieve the form data.
        $data = $this->form->getState();
        $translations = $data['translations'];

        // Prepare separate arrays for each language.
        $enData = [];
        $arData = [];
        foreach ($translations as $entry) {
            $key = $entry['key'];
            $enData[$key] = $entry['en'];
            $arData[$key] = $entry['ar'];
        }

        // Save the arrays back to their respective JSON files.
        $enPath = base_path('lang/en.json');
        $arPath = base_path('lang/ar.json');
        File::put($enPath, json_encode($enData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        File::put($arPath, json_encode($arData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Optionally, send a notification to the user.
        Notification::make()
            ->title('Translations updated successfully.')
            ->success()
            ->send();
    }
}
